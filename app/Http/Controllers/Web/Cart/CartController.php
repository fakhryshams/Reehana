<?php

namespace App\Http\Controllers\Web\Cart;

use App\AdminModel\AdminCountry;
use App\AdminModel\Product\AdminProduct;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\UserModel\Cart\ShoppingCart;
use App\UserModel\Cart\ShoppingCartDetail;
use App\UserModel\UserAddress;
use App\UserModel\TemporaryOrder;
use App\UserModel\TemporaryOrderDetail;
use Auth;
use DB;
use App\Services\FedExService;
use App\Services\ShippingService;
use App\Services\CustomizedOrderSyncService;
use App\Services\PaymentCalculationService;
use App\AdminModel\City\AdminCityDescription;
use App\Exceptions\FedExAddressValidationException;
use App\Exceptions\FedExRateException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CartController extends Controller {

	private $module = '.cart';
	private $langFile = 'web';

	/**
	 * Show the cart .
	 */
	public function index()
	{
		$country  = AdminCountry::getCountry(1);
		$cart = [];
		$totalShipping = 0;
		$productShipping = [];
		$customizedOrder = session('customized_order_details');
		if (!empty($customizedOrder) && is_array($customizedOrder)) {
			$sanitizedCustomOrder = $this->sanitizeCustomizedOrderDetails($customizedOrder);

			if (!empty($sanitizedCustomOrder['temporary_order_id'])) {
				$tempDraft = TemporaryOrder::find($sanitizedCustomOrder['temporary_order_id']);
				if ($tempDraft) {
					$linkedOrder = $tempDraft->getLinkedOrder();
					$historicalPaid = $linkedOrder ? PaymentCalculationService::getSuccessfulPaymentTotal($linkedOrder->id) : 0.0;
					$isAdvanceDone = $linkedOrder ? PaymentCalculationService::isAdvancePaymentDone($linkedOrder) : false;
					$paymentState = PaymentCalculationService::getPaymentState($tempDraft, $linkedOrder);

					if ($historicalPaid > 0) {
						$sanitizedCustomOrder['payment']['advance'] = $historicalPaid;
						$sanitizedCustomOrder['payment']['paid'] = $historicalPaid;
						$sanitizedCustomOrder['calculation']['advance'] = $historicalPaid;
						$sanitizedCustomOrder['calculation']['paid'] = $historicalPaid;
					}
					if ($linkedOrder) {
						$sanitizedCustomOrder['order_id'] = $linkedOrder->id;
					}
					$sanitizedCustomOrder['is_advance_payment_done'] = $isAdvanceDone ? 1 : 0;
					$sanitizedCustomOrder['payment_state'] = $paymentState;
					$sanitizedCustomOrder['can_generate_pending_link'] = $paymentState['can_generate_pending_link'];
				}
			}

			if ($sanitizedCustomOrder !== $customizedOrder) {
				session(['customized_order_details' => $sanitizedCustomOrder]);
			}
		}

		$user = Auth::user();
		$address = null;
		$pendingDrafts = collect();
		$activeDraftId = session('customized_order_details.temporary_order_id', null);

		if ($user) {
			$pendingDrafts = TemporaryOrder::where('user_id', $user->id)
				->pending()
				->orderBy('id', 'desc')
				->get();

			$cart = Helper::getShoppingCart($user->id);
			$address = UserAddress::where('is_default', 1)
				->where('user_id', $user->id)
				->first();

			if ($address && count($cart) > 0) {
				$shippingService = new ShippingService();
				try {
					$shippingData = $shippingService->getShippingWithCache(
						$address,
						$cart,
						$user->id
					);
					session()->forget('checkout_error');
				} catch (FedExAddressValidationException $e) {
					session()->flash('checkout_error', $e->getMessage());
					$shippingData = ['totalShipping' => 0, 'productShipping' => []];
				} catch (FedExRateException $e) {
					// FedEx required for international — surface unavailable message
					session()->flash('checkout_error', 'Shipping charges are currently unavailable. Please refresh the page to try again.');
					$shippingData = ['totalShipping' => 0, 'productShipping' => []];
				}
				
				$totalShipping = $shippingData['totalShipping'];
				$productShipping = $shippingData['productShipping'];

				$cartSubTotal = 0;
				foreach ($cart as $record) {
					$product = AdminProduct::find($record->product_id);
					if (!$product) continue;
					$pReg = $product->product_regular_price;
					$pSale = $product->product_sale_price;
					if ($record->size_id || $record->color_id) {
						$attr = $product->getProductAttributeProductPage($product->id, $record->size_id, $record->color_id);
						if ($attr) {
							$pReg = $attr->product_regular_price;
							$pSale = $attr->product_sale_price;
						}
					}
					$price = ($product->is_product_sale_price_null == 0 && $pSale) ? $pSale : $pReg;
					$cartSubTotal += ($price * $record->quantity);
					if ($record->is_monogram == 1) {
						$currency = Helper::getDefaultCurrency();
						$currencyRate = (float)($currency->value ?? 1);
						$monogramPrice = Helper::getMonogramPrice() * ($currencyRate > 0 ? $currencyRate : 1);
						if ($record->is_same == 1) {
							$cartSubTotal += ($monogramPrice * $record->quantity);
						} else {
							$monogramCount = \App\UserModel\Cart\MonogramShoppingCartDetail::where('shopping_cart_detail_id', $record->id)->count();
							$cartSubTotal += ($monogramPrice * $monogramCount);
						}
					}
				}

				$totalShipping = Helper::getShippingAmount($cartSubTotal, $totalShipping, $address);

				// Scale productShipping proportionally if getShippingAmount changed or returned 0 (free shipping)
				$totalShippingFloat = (float) str_replace(',', '', (string) $totalShipping);
				$rawShippingFloat = (float) str_replace(',', '', (string) ($shippingData['totalShipping'] ?? 0));
				if ($totalShippingFloat <= 0) {
					foreach ($productShipping as $pid => $v) {
						$productShipping[$pid] = Helper::formatNumber(0);
					}
				} elseif ($rawShippingFloat > 0 && abs($totalShippingFloat - $rawShippingFloat) > 0.0001) {
					$runningSum = 0;
					$keys = array_keys($productShipping);
					$lastKey = end($keys);
					foreach ($productShipping as $pid => $v) {
						if ($pid === $lastKey) {
							$itemShipping = round($totalShippingFloat - $runningSum, 3);
						} else {
							$oldVal = (float) str_replace(',', '', (string) $v);
							$itemShipping = round($totalShippingFloat * ($oldVal / $rawShippingFloat), 3);
							$runningSum += $itemShipping;
						}
						$productShipping[$pid] = Helper::formatNumber($itemShipping);
					}
				}

				foreach ($cart as $record) {
					$record->shipping_cost = $totalShipping;
				}
			}
		} elseif (session('cart')) {
			$cart = Helper::getShoppingCart();
			if (count($cart) > 0) {
				$cartSubTotal = 0;
				foreach ($cart as $record) {
					$product = AdminProduct::find($record->product_id);
					if (!$product) continue;
					$pReg = $product->product_regular_price;
					$pSale = $product->product_sale_price;
					if ($record->size_id || $record->color_id) {
						$attr = $product->getProductAttributeProductPage($product->id, $record->size_id, $record->color_id);
						if ($attr) {
							$pReg = $attr->product_regular_price;
							$pSale = $attr->product_sale_price;
						}
					}
					$price = ($product->is_product_sale_price_null == 0 && $pSale) ? $pSale : $pReg;
					$cartSubTotal += ($price * $record->quantity);
				}
				$shippingService = new ShippingService();
				try {
					$shippingData = $shippingService->getShippingWithCache(null, $cart, null);
					$rawShipping = (float) str_replace(',', '', (string) ($shippingData['totalShipping'] ?? 0));
					$productShipping = $shippingData['productShipping'] ?? [];
				} catch (\Exception $e) {
					$rawShipping = 0;
				}
				$totalShipping = Helper::getShippingAmount($cartSubTotal, $rawShipping, null);
				$totalShippingFloat = (float) str_replace(',', '', (string) $totalShipping);
				if ($totalShippingFloat <= 0) {
					foreach ($productShipping as $pid => $v) {
						$productShipping[$pid] = Helper::formatNumber(0);
					}
				} elseif ($rawShipping > 0 && abs($totalShippingFloat - $rawShipping) > 0.0001) {
					$runningSum = 0;
					$keys = array_keys($productShipping);
					$lastKey = end($keys);
					foreach ($productShipping as $pid => $v) {
						if ($pid === $lastKey) {
							$itemShipping = round($totalShippingFloat - $runningSum, 3);
						} else {
							$oldVal = (float) str_replace(',', '', (string) $v);
							$itemShipping = round($totalShippingFloat * ($oldVal / $rawShipping), 3);
							$runningSum += $itemShipping;
						}
						$productShipping[$pid] = Helper::formatNumber($itemShipping);
					}
				}
				foreach ($cart as $record) {
					$record->shipping_cost = $totalShipping;
				}
			}
		}

		return view('web.cart.index', compact('country', 'totalShipping', 'cart', 'pendingDrafts', 'activeDraftId', 'productShipping'));
	}

	public function removeCart($id, $sizeId = '', $colorId = '') {

		$user = Auth::user();
		if ($user) {
			DB::beginTransaction();
			$shoppingCartDetail = ShoppingCartDetail::where('user_id', $user->id)->where('product_id', $id);
			if ($sizeId && $sizeId != 's') {
				$shoppingCartDetail->where('size_id', $sizeId);
			}
			if ($colorId && $colorId != 'c') {
				$shoppingCartDetail->where('color_id', $colorId);
			}
			$shoppingCartDetail = $shoppingCartDetail->first();

			if ($shoppingCartDetail) {
				if ($shoppingCartDetail->delete()) {
					$shoppingCartCount = ShoppingCartDetail::where('user_id', $user->id)->count();
					DB::commit();
					$shippingDataFull = $this->getShippingData();
					$shippingCharge = 0;
					$data = $this->getUpdatedProduct();
					if (count($data) > 0 && isset($data[count($data) - 1]['shipping'])) {
						$shippingCharge = (float) str_replace(',', '', (string) $data[count($data) - 1]['shipping']);
					}
					return array(
						'status' => true,
						'message' => \Lang::get($this->langFile . '.product-remove-cart-message'),
						'count' => $shoppingCartCount,
						'data' => $data,
						'shipping' => Helper::formatNumber($shippingCharge),
						'productShipping' => $shippingDataFull['productShipping'] ?? [],
						'shippingUnavailable' => !empty($shippingDataFull['unavailable']),
						'view' => \View::make('web.product.cart')->render()
					);
				} else {
					DB::rollback();
					return array('status' => false, 'message' => \Lang::get($this->langFile . '.error-message'));
				}
			}
		} else {
			DB::beginTransaction();
			$cart = session()->get('cart');
			$shoppingCartDetail = ShoppingCartDetail::where('shopping_cart_id', $cart)->where('product_id', $id);
			if ($sizeId && $sizeId != 's') {
				$shoppingCartDetail->where('size_id', $sizeId);
			}
			if ($colorId && $colorId != 'c') {
				$shoppingCartDetail->where('color_id', $colorId);
			}
			$shoppingCartDetail = $shoppingCartDetail->first();

			if ($shoppingCartDetail) {
				if ($shoppingCartDetail->delete()) {
					$shoppingCartCount = ShoppingCartDetail::where('shopping_cart_id', $cart)->count();
					if ($shoppingCartCount == 0) {
						$shoppingCart = ShoppingCart::find($cart);
						$shoppingCart->delete();
						session()->put('cart', null);
						// session::forget('cart');
					}
					DB::commit();
					$shippingDataFull = $this->getShippingData();
					$shippingCharge = 0;
					$data = $this->getUpdatedProduct();
					if (count($data) > 0 && isset($data[count($data) - 1]['shipping'])) {
						$shippingCharge = (float) str_replace(',', '', (string) $data[count($data) - 1]['shipping']);
					}
					return array(
						'status' => true,
						'message' => \Lang::get($this->langFile . '.product-remove-cart-message'),
						'count' => $shoppingCartCount,
						'data' => $data,
						'shipping' => Helper::formatNumber($shippingCharge),
						'productShipping' => $shippingDataFull['productShipping'] ?? [],
						'shippingUnavailable' => !empty($shippingDataFull['unavailable']),
						'view' => \View::make('web.product.cart')->render()
					);
				} else {
					DB::rollback();
					return array('status' => false, 'message' => \Lang::get($this->langFile . '.error-message'));
				}
			}
		}
	}

	
	public function getUpdatedProduct() {
		$cart = [];
		$priceUpdate = [];
		$user = Auth::user();
		$tax = Helper::getTax();
		$monogramPrice = \App\Helpers\Helper::getMonogramPrice();
		$currency = Helper::getDefaultCurrency();

		if ($user) {
			$cart = ShoppingCartDetail::where('user_id', $user->id)->get();
		} elseif (session('cart')) {
			$cart = ShoppingCartDetail::where('shopping_cart_id', session('cart'))->get();
		}

		// 1. Calculate regular cart subtotal across all items
		$regularCartTotal = 0;
		foreach ($cart as $record) {
			if (isset($record->is_active) && $record->is_active == 0) {
				continue;
			}
			$product = AdminProduct::find($record->product_id);
			if (!$product) continue;
			$pReg = $product->product_regular_price;
			$pSale = $product->product_sale_price;
			if ($record->size_id || $record->color_id) {
				$attr = $product->getProductAttributeProductPage($product->id, $record->size_id, $record->color_id);
				if ($attr) {
					$pReg = $attr->product_regular_price;
					$pSale = $attr->product_sale_price;
				}
			}
			$price = ($product->is_product_sale_price_null == 0 && $pSale) ? $pSale : $pReg;
			$regularCartTotal += ($price * $record->quantity);
			if ($record->is_monogram == 1) {
				$currencyRate = (float)($currency->value ?? 1);
				$convertedMonogramPrice = $monogramPrice * ($currencyRate > 0 ? $currencyRate : 1);
				if ($record->is_same == 1) {
					$regularCartTotal += ($convertedMonogramPrice * $record->quantity);
				} else {
					$monogramCount = \App\UserModel\Cart\MonogramShoppingCartDetail::where('shopping_cart_detail_id', $record->id)->count();
					$regularCartTotal += ($convertedMonogramPrice * $monogramCount);
				}
			}
		}

		// 2. Authoritative regular shipping calculation using configured threshold
		$baseShipping = $this->getUpdatedShipping();
		$shippingcharge = Helper::getShippingAmount($regularCartTotal, $baseShipping);

		// 3. Coupon calculation on regular subtotal
		$appliedCoupon = session('couponCode');
		if ($user && $appliedCoupon && isset($appliedCoupon['user_id']) && $appliedCoupon['user_id'] != $user->id) {
			$appliedCoupon = [];
		}
		$couponDiscountFinal = 0;
		if ($appliedCoupon) {
			$couponDiscountIn = $appliedCoupon['coupon_discount_in'] ?? '';
			$couponDiscount = $appliedCoupon['coupon_discount'] ?? 0;
			if ($couponDiscountIn && $couponDiscount) {
				if ($couponDiscountIn == 'P') {
					$couponDiscountFinal = ($regularCartTotal * $couponDiscount) / 100;
				} else if ($couponDiscountIn == 'F') {
					$couponDiscountFinal = $regularCartTotal - $couponDiscount;
				}
			}
		}

		// 4. Gift wrap and Gift box calculations
		$setting = \App\Helpers\Helper::getSetting();
		$giftprice = 0;
		if (session('gift_wrap')) {
			$giftWrapSetting = $setting->firstWhere('id', 33);
			$giftprice = $giftWrapSetting ? (float)$giftWrapSetting->setting_val : 0;
			$giftMinPrice = \App\Helpers\Helper::getGiftMinPrice() * ($currency->value ?? 1);
			if ($regularCartTotal >= $giftMinPrice) {
				$giftprice = 0;
			}
		}

		$giftboxprice = 0;
		if (session('gift_box')) {
			$giftBoxSetting = $setting->firstWhere('id', 43);
			$giftboxprice = $giftBoxSetting ? (float)$giftBoxSetting->setting_val : 0;
			$giftboxMinPrice = \App\Helpers\Helper::getGiftBoxMinPrice() * ($currency->value ?? 1);
			if ($regularCartTotal >= $giftboxMinPrice) {
				$giftboxprice = 0;
			}
		}

		$giftprice = $giftprice * ($currency->value ?? 1);
		$giftboxprice = $giftboxprice * ($currency->value ?? 1);

		// Custom order advance
		$customOrderDetails = session('customized_order_details');
		$customAdvance = 0;
		if ($customOrderDetails && isset($customOrderDetails['payment']['advance']) && is_numeric($customOrderDetails['payment']['advance'])) {
			$customAdvance = (float) str_replace(',', '', (string)$customOrderDetails['payment']['advance']);
		}

		$taxval = ($regularCartTotal * $tax) / 100;
		$regularPayable = max(0, $regularCartTotal + $shippingcharge + $giftprice + $giftboxprice - $couponDiscountFinal);
		$final_total = $regularPayable + $customAdvance;

		foreach ($cart as $id => $record) {
			$intlShipFlag = true;
			$id = $record->product_id;
			$product = AdminProduct::find($id);
			if (!$product) continue;

			$sizeId = $record['size_id'];
			$colorId = $record['color_id'];
			$product_weight = $product->product_weight;

			$product_regular_price = $product->product_regular_price;
			$product_sale_price = $product->product_sale_price;
			$is_product_sale_price_null = $product->is_product_sale_price_null;

			if ($sizeId || $colorId) {
				$attributePrice = $product->getProductAttributeProductPage($product->id, $sizeId, $colorId);
				if ($attributePrice) {
					$product_regular_price = $attributePrice->product_regular_price;
					$product_sale_price = $attributePrice->product_sale_price;
					$is_product_sale_price_null = $attributePrice->is_product_sale_price_null;
					$product_weight = $attributePrice->weight;
				}
			}
			$price = ($is_product_sale_price_null == 0 && $product_sale_price) ? $product_sale_price : $product_regular_price;
			$sub_total = $price * $record['quantity'];

			if (isset($record->is_active) && $record->is_active == 0) {
				$intlShipFlag = false;
			}

			$priceUpdate[] = array(
				'id' => $id,
				'size_id' => $sizeId,
				'color_id' => $colorId,
				'price' => Helper::formatNumber($sub_total),
				'total' => Helper::formatNumber($regularCartTotal + $customAdvance),
				'regular_total' => Helper::formatNumber($regularCartTotal),
				'shipping' => Helper::formatNumber($shippingcharge),
				'tax' => Helper::formatNumber($taxval),
				'final_total' => Helper::formatNumber($final_total),
				'couponDiscountFinal' => "- " . Helper::formatNumber($couponDiscountFinal),
				'is_active' => $intlShipFlag,
			);
		}
		return $priceUpdate;
	}

    public function getUpdatedShipping()
    {
        $shippingData = $this->getShippingData();
        return (float)($shippingData['totalShipping'] ?? 0);
    }

    /**
     * Returns both the cart-level total shipping AND per-product weight-split amounts.
     * Used by cart update and remove AJAX responses so each product box shows its own share.
     */
    public function getShippingData(): array
    {
        $user = Auth::user();
        $cart = [];
        $address = null;

        if ($user) {
            $cart = ShoppingCartDetail::where('user_id', $user->id)->get();
            $selectedAddressId = session('default_address');
            if ($selectedAddressId) {
                $address = UserAddress::where('id', $selectedAddressId)->where('is_active', 1)->first();
            }
            if (!$address) {
                $address = UserAddress::where('user_id', $user->id)->where('is_default', 1)->first();
            }
        } elseif (session('cart')) {
            $cart = ShoppingCartDetail::where('shopping_cart_id', session('cart'))->get();
        }

        if (count($cart) == 0) {
            return ['totalShipping' => 0, 'productShipping' => []];
        }

        $shippingService = new ShippingService();
        try {
            $shippingData = $shippingService->getShippingWithCache(
                $address,
                $cart,
                $user ? $user->id : null
            );
        } catch (FedExAddressValidationException | FedExRateException $e) {
            session()->flash('checkout_error', $e->getMessage());
            return ['totalShipping' => 0, 'productShipping' => [], 'unavailable' => true];
        } catch (\Exception $e) {
            return ['totalShipping' => 0, 'productShipping' => [], 'unavailable' => true];
        }

        return [
            'totalShipping'   => (float) str_replace(',', '', (string) ($shippingData['totalShipping'] ?? 0)),
            'productShipping' => $shippingData['productShipping'] ?? [],
        ];
    }

	public function getCustomizedItem() {
		return view('web.cart.custimized-order-item');
	}

	private function data(\Illuminate\Http\Request $request): array
	{
		$customizedOrder = session('customized_order_details', []);
		if ($request->filled('temporary_order_id')) {
			$query = TemporaryOrder::where('id', $request->get('temporary_order_id'));
			if (Auth::check()) {
				$query->where('user_id', Auth::id());
			}
			$tempDraft = $query->first();
			if ($tempDraft) {
				$rawDetails = is_array($tempDraft->custom_order_details)
					? $tempDraft->custom_order_details
					: (json_decode($tempDraft->custom_order_details, true) ?: []);
				if (!empty($rawDetails)) {
					$customizedOrder = $rawDetails;
				}
			}
		}

		if (!empty($customizedOrder) && is_array($customizedOrder)) {
			$customizedOrder = $this->sanitizeCustomizedOrderDetails($customizedOrder);
			session(['customized_order_details' => $customizedOrder]);
		}
		$items = $customizedOrder['items'] ?? [];

		if (empty($items)) {
			return [];
		}

		$language = Helper::getLanguage();
		$currency = Helper::getDefaultCurrency();
		$currencyCode = $currency ? $currency->code : config('custom.currency');

		$customer = $customizedOrder['customer'] ?? [];
		$payment = $customizedOrder['payment'] ?? [];
		$type = $customizedOrder['type'] ?? 'purchase_order';

		$subTotal = 0;
		$previewItems = [];
		foreach ($items as $item) {
			$quantity = (float) ($item['quantity'] ?? 0);
			$price = (float) ($item['price'] ?? 0);
			$total = (float) ($item['total'] ?? ($price * $quantity));
			$subTotal += $total;

			$previewItems[] = [
				'item_code' => $item['item_code'] ?? '',
				'product_title' => $item['product_title'] ?? '',
				'description' => $item['description'] ?? '',
				'color' => $item['color'] ?? '',
				'size' => $item['size'] ?? '',
				'price' => $price,
				'quantity' => $quantity,
				'total' => $total,
				'image' => $this->normalizeCustomizedImagePath($item['image'] ?? null),
			];
		}

		$shipping = (float) ($customizedOrder['shipping'] ?? 0);
		$discountType = $customizedOrder['discount_type'] ?? '';
		$discountVal = (float) ($customizedOrder['discount_val'] ?? 0);
		$discountAmount = 0;
		if ($discountType === 'percentage') {
			$discountAmount = ($subTotal * $discountVal) / 100;
		} elseif ($discountType === 'flat') {
			$discountAmount = $discountVal;
		}
		$discountAmount = min($discountAmount, $subTotal + $shipping);
		$grandTotal = max(0, $subTotal + $shipping - $discountAmount);
		$advance = (float) ($payment['advance'] ?? 0);
		$pending = max(0, $grandTotal - $advance);

		$customizedOrder['calculation'] = [
			'sub_total' => $subTotal,
			'shipping' => $shipping,
			'discount_type' => $discountType,
			'discount_value' => $discountVal,
			'discount_amount' => $discountAmount,
			'grand_total' => $grandTotal,
			'advance' => $advance,
			'pending' => $pending,
		];

		$isPurchaseOrder = $type === 'purchase_order';

		// Resolve Temporary Order ID from session, items, request or database
		$temporaryOrderId = $customizedOrder['temporary_order_id'] ?? null;
		if (empty($temporaryOrderId)) {
			foreach ($items as $item) {
				if (!empty($item['temporary_order_id'])) {
					$temporaryOrderId = $item['temporary_order_id'];
					break;
				}
			}
		}
		if (empty($temporaryOrderId) && session()->has('customized_items')) {
			$sessionCustomItems = session('customized_items', []);
			foreach ($sessionCustomItems as $sItem) {
				if (!empty($sItem['temporary_order_id'])) {
					$temporaryOrderId = $sItem['temporary_order_id'];
					break;
				}
			}
		}
		if (empty($temporaryOrderId) && $request->filled('temporary_order_id')) {
			$temporaryOrderId = $request->get('temporary_order_id');
		}

		if (!empty($temporaryOrderId)) {
			$tempRecord = \App\UserModel\TemporaryOrder::find($temporaryOrderId);
			if ($tempRecord) {
				$temporaryOrderId = $tempRecord->id;
				if (empty($customizedOrder['type']) && !empty($tempRecord->type)) {
					$type = $tempRecord->type;
					$isPurchaseOrder = ($type === 'purchase_order');
				}
			}
		}

		$previewSource = $request->get('source', session('customized_preview_source', 'cart'));
		session(['customized_preview_source' => $previewSource]);

		return compact(
			'customizedOrder',
			'previewItems',
			'customer',
			'payment',
			'type',
			'isPurchaseOrder',
			'subTotal',
			'shipping',
			'discountType',
			'discountVal',
			'discountAmount',
			'grandTotal',
			'advance',
			'pending',
			'currencyCode',
			'language',
			'previewSource',
			'temporaryOrderId'
		);
	}

	public function customizedPreview(\Illuminate\Http\Request $request)
	{
		$data = $this->data($request);
		if (empty($data) || empty($data['previewItems'])) {
			return redirect()->route('web.cart.index');
		}

		return view('web.cart.customized-preview', $data);
	}

	public function pdf(\Illuminate\Http\Request $request)
	{
		try {
			$data = $this->data($request);
			if (empty($data) || empty($data['previewItems'])) {
				abort(404, 'No items found for customized order preview.');
			}

			// Pre-calculate extra view attributes for PDF consistency
			$data['customerCountry'] = '';
			if (!empty($data['customer']['country_id'])) {
				$cn = \App\AdminModel\AdminCountryDescription::where('country_id', $data['customer']['country_id'])->first();
				$data['customerCountry'] = $cn ? $cn->country_name : '';
			}

			$data['documentDate'] = now()->format('d M, Y');
			$data['tempDocPrefix'] = $data['isPurchaseOrder'] ? 'T-PO' : 'T-QO';
			$data['headPrefix'] = $data['tempDocPrefix'];
			$data['summaryLabel'] = $data['isPurchaseOrder'] ? __('web.po_summary') : __('web.qo_summary');
			$data['itemsCount'] = count($data['previewItems']);
			$data['pendingAmount'] = $data['isPurchaseOrder'] ? max(0, $data['grandTotal'] - $data['advance']) : $data['grandTotal'];

			// Dynamic columns
			$showColor = false;
			$showSize = false;
			$showItemCode = false;
			foreach ($data['previewItems'] as $pi) {
				if (!empty($pi['color'])) $showColor = true;
				if (!empty($pi['size'])) $showSize = true;
				if (!empty($pi['item_code'])) $showItemCode = true;
			}
			$data['showColor'] = $showColor;
			$data['showSize'] = $showSize;
			$data['showItemCode'] = $showItemCode;

			// Sort items identical to preview
			$visibleItems = collect($data['previewItems'])->values()->all();
			usort($visibleItems, function ($a, $b) {
				$aHasData = !empty($a['product_title'])
					|| !empty($a['item_code'])
					|| !empty($a['description'])
					|| !empty($a['image'])
					|| !empty($a['color'])
					|| !empty($a['size'])
					|| !empty($a['quantity'])
					|| !empty($a['price'])
					|| !empty($a['total']);

				$bHasData = !empty($b['product_title'])
					|| !empty($b['item_code'])
					|| !empty($b['description'])
					|| !empty($b['image'])
					|| !empty($b['color'])
					|| !empty($b['size'])
					|| !empty($b['quantity'])
					|| !empty($b['price'])
					|| !empty($b['total']);

				if ($aHasData === $bHasData) {
					return 0;
				}
				return $aHasData ? 1 : -1;
			});
			$data['visibleItems'] = $visibleItems;

			// Image path resolver with absolute local path fallback & rounded-corners generator
			$data['pdfLogo'] = public_path('front/img/Rehana-Logo-HD-Left.png');
			$defaultImg = public_path('storage/default.png');
			if (!file_exists($defaultImg)) {
				$defaultImg = storage_path('app/public/default.png');
			}
			$data['defaultImagePath'] = $defaultImg;
			$data['resolveImagePath'] = function ($rawPath) use ($defaultImg) {
				if (empty($rawPath)) {
					$matched = $defaultImg;
				} else {
					$clean = ltrim(str_replace('\\', '/', $rawPath), '/');
					$clean = preg_replace('/^public\//', '', $clean);
					$clean = preg_replace('/^storage\//', '', $clean);

					$candidates = [
						public_path('storage/' . $clean),
						storage_path('app/public/' . $clean),
						public_path($clean),
					];
					$matched = null;
					foreach ($candidates as $cand) {
						if (file_exists($cand)) {
							$matched = $cand;
							break;
						}
					}
					if (!$matched) {
						$matched = $defaultImg;
					}
				}

				if (!$matched || !file_exists($matched)) {
					return null;
				}

				// Generate cached rounded-corner thumbnail with border
				try {
					$cacheDir = storage_path('app/mpdf/rounded_thumbs');
					if (!is_dir($cacheDir)) {
						@mkdir($cacheDir, 0775, true);
					}
					$cacheFile = $cacheDir . '/' . md5($matched . filemtime($matched)) . '.png';
					if (file_exists($cacheFile)) {
						return $cacheFile;
					}

					$info = @getimagesize($matched);
					if (!$info) {
						return $matched;
					}
					$mime = $info['mime'] ?? '';
					if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
						$srcImg = @imagecreatefromjpeg($matched);
					} elseif ($mime === 'image/png') {
						$srcImg = @imagecreatefrompng($matched);
					} elseif ($mime === 'image/webp' && function_exists('imagecreatefromwebp')) {
						$srcImg = @imagecreatefromwebp($matched);
					} else {
						return $matched;
					}

					if (!$srcImg) {
						return $matched;
					}

					$w = 208; // 52px * 4 for sharp PDF quality
					$h = 208;
					$radius = 16; // proportional rounded corners

					$origW = imagesx($srcImg);
					$origH = imagesy($srcImg);

					$resized = imagecreatetruecolor($w, $h);
					imagealphablending($resized, false);
					imagesavealpha($resized, true);
					$transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
					imagefilledrectangle($resized, 0, 0, $w, $h, $transparent);
					imagecopyresampled($resized, $srcImg, 0, 0, 0, 0, $w, $h, $origW, $origH);
					imagedestroy($srcImg);

					// Mask with rounded corners
					$mask = imagecreatetruecolor($w, $h);
					imagealphablending($mask, false);
					imagesavealpha($mask, true);
					imagefilledrectangle($mask, 0, 0, $w, $h, $transparent);
					$opaque = imagecolorallocate($mask, 255, 255, 255);
					imagefilledrectangle($mask, $radius, 0, $w - $radius, $h, $opaque);
					imagefilledrectangle($mask, 0, $radius, $w, $h - $radius, $opaque);
					imagefilledellipse($mask, $radius, $radius, $radius * 2, $radius * 2, $opaque);
					imagefilledellipse($mask, $w - $radius, $radius, $radius * 2, $radius * 2, $opaque);
					imagefilledellipse($mask, $radius, $h - $radius, $radius * 2, $radius * 2, $opaque);
					imagefilledellipse($mask, $w - $radius, $h - $radius, $radius * 2, $radius * 2, $opaque);

					for ($x = 0; $x < $w; $x++) {
						for ($y = 0; $y < $h; $y++) {
							$alpha = (imagecolorat($mask, $x, $y) >> 24) & 0x7F;
							if ($alpha > 0) {
								$c = imagecolorat($resized, $x, $y);
								$r = ($c >> 16) & 0xFF;
								$g = ($c >> 8) & 0xFF;
								$b = $c & 0xFF;
								$newC = imagecolorallocatealpha($resized, $r, $g, $b, 127);
								imagesetpixel($resized, $x, $y, $newC);
							}
						}
					}
					imagedestroy($mask);

					// Draw neat border matching table bottom border (#dddddd) around rounded box
					// Note: Resized canvas is 208px, displayed at 52px (ratio 4x). A 2px line rendered at 4x gives crisp 0.5px border matching table border.
					$borderColor = imagecolorallocate($resized, 205, 205, 205);
					imagesetthickness($resized, 2);
					imageline($resized, $radius, 1, $w - $radius, 1, $borderColor);
					imageline($resized, $radius, $h - 2, $w - $radius, $h - 2, $borderColor);
					imageline($resized, 1, $radius, 1, $h - $radius, $borderColor);
					imageline($resized, $w - 2, $radius, $w - 2, $h - $radius, $borderColor);
					imagearc($resized, $radius, $radius, $radius * 2, $radius * 2, 180, 270, $borderColor);
					imagearc($resized, $w - $radius - 1, $radius, $radius * 2, $radius * 2, 270, 360, $borderColor);
					imagearc($resized, $w - $radius - 1, $h - $radius - 1, $radius * 2, $radius * 2, 0, 90, $borderColor);
					imagearc($resized, $radius, $h - $radius - 1, $radius * 2, $radius * 2, 90, 180, $borderColor);

					imagepng($resized, $cacheFile);
					imagedestroy($resized);

					return $cacheFile;
				} catch (\Exception $e) {
					return $matched;
				}
			};

			$tempDir = storage_path('app/mpdf');
			if (!is_dir($tempDir)) {
				@mkdir($tempDir, 0775, true);
			}

			// $mpdf = new \Mpdf\Mpdf([
			// 	'mode' => 'utf-8',
			// 	'format' => 'A4',
			// 	'margin_top' => 12,
			// 	'margin_left' => 15,
			// 	'margin_right' => 15,
			// 	'margin_bottom' => 28,
			// 	'margin_footer' => 6,
			// 	'margin_header' => 5,
			// 	'tempDir' => $tempDir,
			// 	'autoScriptToLang' => true,
			// 	'autoLangToFont' => true,
			// ]);

			$defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
			$fontDirs = $defaultConfig['fontDir'];
			$customFontDirs = array_merge($fontDirs, [
				resource_path('fonts'),
				storage_path('app/mpdf'),
			]);

			$defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
			$fontData = $defaultFontConfig['fontdata'];
			$customFontData = $fontData + [
				'futura' => [
					'R' => 'GOTHIC.TTF',
					'B' => 'GOTHICB.TTF',
					'I' => 'GOTHICI.TTF',
					'BI' => 'GOTHICBI.TTF',
				],
				'poppinsmedium' => [
					'R' => 'Poppins-Medium.ttf',
				],
				'poppinslight' => [
					'R' => 'Poppins-Regular.ttf',
				],
			];

			$mpdf = new \Mpdf\Mpdf([
				'mode' => 'utf-8',
				'format' => 'A4',

				'margin_top' => 25,
				'margin_left' => 8,
				'margin_right' => 8,
				'margin_bottom' => 25,

				'margin_header' => 5,
				'margin_footer' => 8,

				'tempDir' => $tempDir,
				'autoScriptToLang' => true,
				'autoLangToFont' => true,

				'useFixedNormalLineHeight' => true,
				'normalLineheight' => 1.4,

				'fontDir' => $customFontDirs,
				'fontdata' => $customFontData,
				'default_font' => 'futura',
			]);

			// $footerHtml = view('partials.pdf-footer-mpdf', $data)->render();

			// // Apply footer to odd and even pages
			// $mpdf->SetHTMLFooter($footerHtml, 'O');
			// $mpdf->SetHTMLFooter($footerHtml, 'E');

			$html = view('customized-preview-pdf', $data)->render();

			$mpdf->WriteHTML($html);

			$poNumber = !empty($data['temporaryOrderId']) ? $data['temporaryOrderId'] : 'ORDER';
			$filename = "T-PO-{$poNumber}.pdf";

			return response($mpdf->Output($filename, \Mpdf\Output\Destination::STRING_RETURN))
				->header('Content-Type', 'application/pdf')
				->header('Content-Disposition', 'inline; filename="' . $filename . '"');
		} catch (\Exception $e) {
			Log::error('mPDF PDF Generation Error: ' . $e->getMessage(), [
				'exception' => $e,
				'trace' => $e->getTraceAsString(),
			]);
			return response('Unable to generate PDF at this time. Please try again later.', 500);
		}
	}

	public function submitCustomizedOrder(\Illuminate\Http\Request $request) {
		$validator = \Validator::make($request->all(), [
			'cust_phone' => 'required',
			'cust_email' => 'nullable|email',
			'cust_name' => 'nullable',
			'cust_address_title' => 'nullable',
			// structured address fields
			'cust_country_id' => 'nullable',
			'cust_city' => 'nullable',
			'cust_state' => 'nullable',
			'cust_pin_code' => 'nullable',
			'cust_block' => 'nullable',
			'cust_street' => 'nullable',
			'cust_house_number' => 'nullable',
			'cust_note' => 'nullable|string',
			'custom_item_code' => 'nullable|array',
			'custom_item_code.*' => 'nullable',
			'custom_product_title' => 'nullable|array',
			'custom_product_title.*' => 'nullable',
			'custom_desc' => 'nullable|array',
			'custom_desc.*' => 'nullable',
			'custom_price' => 'nullable|array',
			'custom_price.*' => 'nullable|numeric',
			'custom_qty' => 'nullable|array',
			'custom_qty.*' => 'nullable|numeric|min:0',
			'custom_item_existing_image' => 'nullable|array',
			'custom_item_existing_image.*' => 'nullable|string',
			'custom_item_image' => 'nullable|array',
			'custom_item_image.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
			'custom_shipping' => 'nullable|numeric',
			'custom_discount_type' => 'nullable|in:flat,percentage',
			'custom_discount_val' => 'nullable|numeric',
			'customer_address_id' => 'nullable',
			'billing_address_id' => 'nullable',
			'temporary_order_id' => 'nullable',
		]);

		if ($validator->fails()) {
			$errors = $validator->errors()->toArray();
			$firstField = array_key_first($errors);

			return response()->json([
				'status' => false,
				'message' => $validator->errors()->first(),
				'field' => $firstField,
				'errors' => $errors,
			], 422);
		}

		$uploadedItemImages = $request->file('custom_item_image', []);
		$existingItemImages = array_map([$this, 'normalizeCustomizedImagePath'], $request->input('custom_item_existing_image', []));
		$activeItemIndexes = $this->getMeaningfulCustomizedItemIndexes($request);

		if (!empty($activeItemIndexes)) {
			$itemValidator = \Validator::make($request->all(), $this->buildMeaningfulCustomizedItemValidationRules($activeItemIndexes));

			if ($itemValidator->fails()) {
				$errors = $itemValidator->errors()->toArray();
				$firstField = array_key_first($errors);

				return response()->json([
					'status' => false,
					'message' => $itemValidator->errors()->first(),
					'field' => $firstField,
					'errors' => $errors,
				], 422);
			}
		}

		$currentItems = session('customized_order_details.items', []);
		$previousItemImages = [];
		foreach ($currentItems as $currentItem) {
			if (!empty($currentItem['image'])) {
				$previousItemImages[] = $currentItem['image'];
			}
		}

		$subTotal = 0;

		foreach (($request->custom_price ?? []) as $key => $price) {
			$qty = floatval($request->input("custom_qty.$key", 0));
			$subTotal += (floatval($price) * $qty);
		}

		$shipping = floatval($request->custom_shipping ?? 0);

		$discountType = $request->custom_discount_type;
		$discountVal  = floatval($request->custom_discount_val ?? 0);

		$discountAmount = 0;

		// Percentage discount validation
		if ($discountType === 'percentage') {
			if ($discountVal > 100) {
				return response()->json([
					'status' => false,
					'message' => 'Percentage discount cannot be more than 100%'
				]);
			}
			$discountAmount = ($subTotal * $discountVal) / 100;
		}

		// Flat discount validation
		if ($discountType === 'flat') {
			if ($discountVal >= $subTotal) {
				return response()->json([
					'status' => false,
					'message' => 'Discount amount cannot be greater than order total'
				]);
			}
			$discountAmount = $discountVal;
		}

		// Safety cap (extra protection)
		$discountAmount = min($discountAmount, $subTotal);

		$grandTotal = $subTotal + $shipping - $discountAmount;

		// Never allow negative total
		$grandTotal = max($grandTotal, 0);

		$advance = floatval($request->advance_payment ?? 0);

		// Check for existing linked order paid advance
		$existingLinkedOrderEarly = null;
		$historicalPaidEarly = 0.0;
		$isAdvanceDoneEarly = false;

		if ($request->filled('temporary_order_id') && Auth::check()) {
			$tempEarly = TemporaryOrder::where('id', $request->temporary_order_id)
				->where('user_id', Auth::id())
				->first();
			if ($tempEarly) {
				$existingLinkedOrderEarly = $tempEarly->getLinkedOrder();
				if ($existingLinkedOrderEarly) {
					$historicalPaidEarly = PaymentCalculationService::getSuccessfulPaymentTotal($existingLinkedOrderEarly->id);
					$isAdvanceDoneEarly = PaymentCalculationService::isAdvancePaymentDone($existingLinkedOrderEarly);
				}
			}
		}

		if ($request->custom_req_type === 'purchase_order') {
			if ($existingLinkedOrderEarly && $isAdvanceDoneEarly && $historicalPaidEarly > 0) {
				if ($grandTotal < $historicalPaidEarly) {
					return response()->json([
						'status' => false,
						'message' => 'Order total cannot be less than the paid advance amount of ' . number_format($historicalPaidEarly, 3, '.', '') . ' KWD.',
						'field' => 'advance_payment'
					], 422);
				}
			} elseif ($advance > 0 && $advance > $grandTotal) {
				return response()->json([
					'status' => false,
					'message' => 'Advance payment must be less than or equal to total amount',
					'field' => 'advance_payment'
				], 422);
			}
		}

		$customerAddressId = $request->customer_address_id ?? $request->billing_address_id ?? null;

		// Store in session (structured address)
		$customizedOrder = [
			'type' => $request->custom_req_type ?: 'purchase_order',
			'customer' => [
				'phone' => $request->cust_phone,
				'email' => $request->cust_email,
				'name' => $request->cust_name,
				'country_id' => $request->cust_country_id,
				'city' => $request->cust_city,
				'city_id' => $request->cust_city_id ?? null,
				'state' => $request->cust_state ?? null,
				'pin_code' => $request->cust_pin_code ?? null,
				'block' => $request->cust_block,
				'street' => $request->cust_street,
				'house_number' => $request->cust_house_number,
				'floor' => $request->cust_floor ?? null,
				'address_detail' => $request->cust_address_detail ?? null,
				'address_url' => $request->cust_address_url ?? null,
				'note' => $request->cust_note ?? null,
				'address_title_text' => $request->cust_address_title ?? null,
				'customer_address_id' => $customerAddressId,
				'billing_address_id' => $customerAddressId,
			],
			'calculation' => [
				'sub_total'       => $subTotal,
				'shipping'        => $shipping,
				'discount_type'   => $discountType,
				'discount_value'  => $discountVal,
				'discount_amount' => $discountAmount,
				'grand_total'     => $grandTotal,
			],
            'items' => [],
            'shipping' => $request->custom_shipping ?? 0,
            'discount_type' => $request->custom_discount_type,
            'discount_val' => $request->custom_discount_val,
            'payment' => [
                 'type' => $request->payment_type,
                 'advance' => $request->advance_payment
            ]
        ];

		$existingReferenceImage = $this->normalizeCustomizedImagePath(session('customized_order_details.reference_image'));
		if (!empty($existingReferenceImage)) {
			$customizedOrder['reference_image'] = $existingReferenceImage;
		}

		$isNewAddress = false;

		if($customerAddressId) {
			// Validate customer_address_id belongs to the customer identified by phone/email.
			// If it belongs to a different user, treat it as a new address to prevent
			// accidentally updating another customer's address record.
			$customerAddress = UserAddress::where('id', $customerAddressId)->first();
			if (!$customerAddress) {
				$isNewAddress = true;
			} else {
				// Verify ownership: look up the customer the form identifies
				$ownerByPhone = $request->cust_phone ? \App\User::where('mobile', $request->cust_phone)->first() : null;
				$ownerByEmail = (!$ownerByPhone && $request->cust_email) ? \App\User::where('email', $request->cust_email)->first() : null;
				$identifiedUser = $ownerByPhone ?? $ownerByEmail;

				if ($identifiedUser && $customerAddress->user_id !== $identifiedUser->id) {
					// Address belongs to a different customer — do not update it
					$isNewAddress = true;
				} else {
					// Update existing address if any field is modified
					$hasChanges = false;
					$addrRecord = $customerAddress;
					if ($identifiedUser) {
						$addrRecord = $identifiedUser;
					}
					[$addrFirstName, $addrLastName] = \App\Helpers\Helper::splitFullName($request->cust_name, $addrRecord);

					$mappings = [
						'address_title'  => $request->cust_address_title ?? '',
						'first_name'     => $addrFirstName ?: null,
						'last_name'      => $addrLastName !== '' ? $addrLastName : ($customerAddress->last_name ?? ''),
						'email'          => $request->cust_email ?? null,
						'phone'          => $request->cust_phone ?? null,
						'country_id'     => $request->cust_country_id ?? null,
						'city_id'        => $request->cust_city_id ?? null,
						'city'           => $request->cust_city ?? null,
						'pin_code'       => $request->cust_pin_code ?? null,
						'state_or_province_code' => $request->cust_state ?? null,
						'block'          => $request->cust_block ?? null,
						'street'         => $request->cust_street ?? null,
						'house_number'   => $request->cust_house_number ?? null,
						'floor'          => $request->cust_floor ?? null,
						'appartment'     => $request->cust_appartment ?? null,
						'address_detail' => $request->cust_address_detail ?? null,
					];

					foreach ($mappings as $column => $value) {
						if ($value !== null && $customerAddress->$column != $value) {
							$customerAddress->$column = $value;
							$hasChanges = true;
						}
					}

					if ($hasChanges) {
						$customerAddress->save();
					}
				}
			}
		}
		else {
			$isNewAddress = true;
		}

		if($isNewAddress) {
			if($request->cust_country_id || $request->cust_city || $request->cust_city_id || $request->cust_block || $request->cust_street || $request->cust_house_number || $request->cust_floor || $request->cust_address_detail || $request->cust_address_url) {
				$user = null;
				if($request->cust_phone) {
					$user = \App\User::where('mobile', $request->cust_phone)->first();
				}
				if(!$user && $request->cust_email) {
					$user = \App\User::where('email', $request->cust_email)->first();
				}

				// Create new customer if no existing user was found
				if (!$user) {
					$defaultFirstName = $request->cust_phone ?? ($request->cust_email ?? 'Customer');
					[$newFirstName, $newLastName] = \App\Helpers\Helper::splitFullName($request->cust_name, null, $defaultFirstName);

					// Build a unique username from phone or email
					$usernameBase = $request->cust_phone ?? ($request->cust_email ?? ('cust_' . time()));
					$username = $usernameBase;
					$usernameSuffix = 1;
					while (\App\User::where('username', $username)->exists()) {
						$username = $usernameBase . '_' . $usernameSuffix++;
					}

					// Use provided email; if absent store empty string (column is NOT NULL, no unique index)
					$email = $request->cust_email ?? '';

					$user = new \App\User();
					$user->first_name  = $newFirstName;
					$user->last_name   = $newLastName;
					$user->username    = $username;
					$user->email       = $email;
					$user->mobile      = $request->cust_phone ?? '';
					$user->password    = \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(32));
					$user->login_type  = 'guest';
					$user->user_type   = 'user';
					$user->is_active   = 1;
					$user->save();
				}

				if($user) {
					[$addrFirstName, $addrLastName] = \App\Helpers\Helper::splitFullName($request->cust_name, $user, $user->first_name ?: 'Customer');

					$model                 = new UserAddress();
					$model->user_id        = $user->id;
					$model->address_title  = $request->cust_address_title ?? "";
					$model->first_name     = $addrFirstName;
					$model->last_name      = $addrLastName;
					$model->email          = $request->cust_email ?? '';
					$model->phone          = $request->cust_phone ?? $user->mobile ?? '';
					$model->country_id     = $request->cust_country_id ?: 0;
					$model->city_id        = $request->cust_city_id ?? null;
					$model->city           = $request->cust_city ?? null;
					$model->pin_code       = $request->cust_pin_code ?? null;
					$model->state_or_province_code = $request->cust_state ?? null;
					//$model->area           = $request->area;
					$model->block          = $request->cust_block ?? null;
					$model->street         = $request->cust_street ?? null;
					$model->house_number   = $request->cust_house_number ?? null;
					$model->floor          = $request->cust_floor ?? null;
					$model->appartment     = $request->cust_appartment ?? null;
					$model->address_detail = $request->cust_address_detail ?? null;
					$model->address_url    = $request->cust_address_url ?? null;
					$model->is_default     = 1;

					$model->save();
					$customerAddressId = $model->id;
					$customizedOrder['customer']['customer_address_id'] = $model->id;
					$customizedOrder['customer']['billing_address_id'] = $model->id;
				}
			}
		}

		$retainedItemImages = [];
		$customizedItems = [];

		foreach(($request->custom_desc ?? []) as $key => $desc) {
			if ($this->isBlankCustomizedItem($request, $key)) {
				continue;
			}

			$price = floatval($request->input("custom_price.$key", 0));
			$qty   = floatval($request->input("custom_qty.$key", 0));
			$total = round($price * $qty, 3);
			$itemImage = $existingItemImages[$key] ?? null;

			if (isset($uploadedItemImages[$key]) && $uploadedItemImages[$key]) {
				$itemImage = $this->storeCustomizedReferenceImage(
					$uploadedItemImages[$key],
					$itemImage
				);
			}

			if (!empty($itemImage)) {
				$retainedItemImages[] = $itemImage;
			}

			if (empty($customizedOrder['reference_image']) && !empty($itemImage)) {
				$customizedOrder['reference_image'] = $itemImage;
			}

            $customizedItems[] = [
				'item_code'     => $request->input("custom_item_code.$key", ''),
				'product_title' => $request->input("custom_product_title.$key", ''),
				'description'   => $desc,
				'color'         => $request->input("custom_color.$key", ''),
				'size'          => $request->input("custom_size.$key", ''),
				'price'         => $price,
				'quantity'      => $qty,
				'total'         => $total,
				'image'         => $itemImage,
			];
        }

		$customizedOrder['items'] = $customizedItems;

		$this->deleteObsoleteCustomizedImages($previousItemImages, $retainedItemImages);

		DB::beginTransaction();
		try {
			$authUser = Auth::user();
			$tempOrder = null;

			if ($authUser) {
				if ($request->filled('temporary_order_id')) {
					$tempOrder = TemporaryOrder::where('id', $request->temporary_order_id)
						->where('user_id', $authUser->id)
						->first();

					if (!$tempOrder) {
						DB::rollBack();
						return response()->json([
							'status' => false,
							'message' => 'Selected draft order not found.'
						], 404);
					}

					$linkedOrderEarlyCheck = $tempOrder->getLinkedOrder();
					$canEdit = $linkedOrderEarlyCheck ? CustomizedOrderSyncService::canCustomerEdit($linkedOrderEarlyCheck) : in_array($tempOrder->status, ['pending', null], true);
					if (!$canEdit) {
						DB::rollBack();
						return response()->json([
							'status' => false,
							'message' => 'This order is currently being processed and cannot be modified directly.'
						], 422);
					}
				} else {
					$tempOrder = new TemporaryOrder();
					$tempOrder->user_id = $authUser->id;
					$tempOrder->status = 'pending';
				}

				$tempOrder->type = $request->custom_req_type ?: 'purchase_order';
				$tempOrder->customer_name = $request->cust_name;
				$tempOrder->customer_phone = $request->cust_phone;
				$tempOrder->customer_email = $request->cust_email;
				$tempOrder->country_id = $request->cust_country_id ?: null;
				$tempOrder->city_id = $request->cust_city_id ?: null;
				$tempOrder->city = $request->cust_city;
				$tempOrder->pin_code = $request->cust_pin_code ?: null;
				$tempOrder->state_or_province_code = $request->cust_state ?: null;
				$tempOrder->block = $request->cust_block;
				$tempOrder->street = $request->cust_street;
				$tempOrder->house_number = $request->cust_house_number;
				$tempOrder->floor = $request->cust_floor;
				$tempOrder->address_detail = $request->cust_address_detail;
				$tempOrder->address_url = $request->cust_address_url;
				$tempOrder->address_title_text = $request->cust_address_title;
				$tempOrder->customer_address_id = $customerAddressId ?: null;
				$tempOrder->note = $request->cust_note;

				$tempOrder->subtotal = $subTotal;
				$tempOrder->shipping_price = $shipping;
				$tempOrder->discount_type = $discountType;
				$tempOrder->discount_val = $discountVal;
				$tempOrder->discount_amount = $discountAmount;
				$tempOrder->grand_total = $grandTotal;

				// Check if this draft is linked to an existing order with historical payment
				$existingLinkedOrder = $tempOrder->getLinkedOrder();
				$historicalPaidAmount = $existingLinkedOrder ? PaymentCalculationService::getSuccessfulPaymentTotal($existingLinkedOrder->id) : 0.0;
				$isAdvanceDone = false;
				if ($existingLinkedOrder) {
					$isAdvanceDone = PaymentCalculationService::isAdvancePaymentDone($existingLinkedOrder);
				}

				// STAGE 2 Validation: If advance payment is done, customer cannot reduce grand total below paid advance
				if ($existingLinkedOrder && $isAdvanceDone && $historicalPaidAmount > 0 && $grandTotal < $historicalPaidAmount) {
					DB::rollBack();
					return response()->json([
						'status' => false,
						'message' => 'Order total cannot be less than the paid advance amount of ' . number_format($historicalPaidAmount, 3, '.', '') . ' KWD.',
						'field' => 'advance_payment'
					], 422);
				}

				$effectiveAdvance = ($historicalPaidAmount > 0) ? $historicalPaidAmount : $advance;
				$beforeAdvance = $tempOrder->advance_price;
				$beforePending = $tempOrder->pending_amount;

				$tempOrder->advance_price = $effectiveAdvance;
				$tempOrder->pending_amount = max(0.0, round($grandTotal - $effectiveAdvance, 3));
				$tempOrder->payment_type = $request->payment_type;

				$isCreateMode = !$request->filled('temporary_order_id');
				$generatePendingLinkReq = (bool) $request->input('generate_pending_payment_link', $request->input('generate_pending_link', 0));

				$isAdvanceDone = false;
				if ($existingLinkedOrder) {
					$isAdvanceDone = PaymentCalculationService::isAdvancePaymentDone($existingLinkedOrder);
				}

				$isAdvanceRequired = ($effectiveAdvance > 0.0001);
				$canGeneratePendingLink = ($tempOrder->pending_amount > 0.0001) && (!$isAdvanceRequired || $isAdvanceDone);

				if ($isCreateMode) {
					$generatePendingLinkAllowed = 0;
				} else {
					$generatePendingLinkAllowed = ($generatePendingLinkReq && $canGeneratePendingLink) ? 1 : 0;
				}

				if ($existingLinkedOrder) {
					$customizedOrder['order_id'] = $existingLinkedOrder->id;
				}
				$customizedOrder['temporary_order_id'] = $tempOrder->id;
				$customizedOrder['is_advance_payment_done'] = $isAdvanceDone ? 1 : 0;
				$customizedOrder['can_generate_pending_link'] = $canGeneratePendingLink ? 1 : 0;
				if ($existingLinkedOrder) {
					$customizedOrder['payment_state'] = PaymentCalculationService::getPaymentState($tempOrder, $existingLinkedOrder);
				}
				$customizedOrder['payment']['advance'] = $effectiveAdvance;
				$customizedOrder['payment']['paid'] = $historicalPaidAmount;
				$customizedOrder['payment']['pending'] = $tempOrder->pending_amount;
				$customizedOrder['payment']['generate_pending_link'] = $generatePendingLinkAllowed;
				$customizedOrder['calculation']['advance'] = $effectiveAdvance;
				$customizedOrder['calculation']['paid'] = $historicalPaidAmount;
				$customizedOrder['calculation']['pending'] = $tempOrder->pending_amount;
				$customizedOrder['calculation']['generate_pending_link'] = $generatePendingLinkAllowed;
				$customizedOrder['generate_pending_link'] = $generatePendingLinkAllowed;

				$tempOrder->custom_order_details = json_encode($customizedOrder);
				$tempOrder->save();

				PaymentCalculationService::logPaymentDebug([
					'order_id' => $existingLinkedOrder ? $existingLinkedOrder->id : 'N/A',
					'temporary_order_id' => $tempOrder->id,
					'user_id' => $tempOrder->user_id,
					'field' => 'temporary_orders.advance_price',
					'before' => $beforeAdvance,
					'request' => $advance,
					'calculated' => $effectiveAdvance,
					'written' => $tempOrder->advance_price,
					'source' => 'CartController::submitCustomizedOrder',
				]);

				PaymentCalculationService::logPaymentDebug([
					'order_id' => $existingLinkedOrder ? $existingLinkedOrder->id : 'N/A',
					'temporary_order_id' => $tempOrder->id,
					'user_id' => $tempOrder->user_id,
					'field' => 'temporary_orders.pending_amount',
					'before' => $beforePending,
					'request' => $request->advance_payment,
					'calculated' => $tempOrder->pending_amount,
					'written' => $tempOrder->pending_amount,
					'source' => 'CartController::submitCustomizedOrder',
				]);

				if (empty($tempOrder->custom_order_number)) {
					$tempOrder->custom_order_number = (string) $tempOrder->id;
					$tempOrder->save();
				}

				// Synchronize details
				TemporaryOrderDetail::where('temporary_order_id', $tempOrder->id)->forceDelete();
				foreach ($customizedItems as $sortIdx => $item) {
					TemporaryOrderDetail::create([
						'temporary_order_id' => $tempOrder->id,
						'product_name' => $item['product_title'] ?? '',
						'item_code' => $item['item_code'] ?? '',
						'description' => $item['description'] ?? '',
						'color' => $item['color'] ?? '',
						'size' => $item['size'] ?? '',
						'price' => $item['price'] ?? 0,
						'quantity' => $item['quantity'] ?? 1,
						'total_price' => $item['total'] ?? 0,
						'image' => $item['image'] ?? '',
						'sort_order' => $sortIdx,
					]);
				}

				// If linked to an actual Order, synchronize the Actual Order and OrderDetails
				$linkedOrder = $tempOrder->getLinkedOrder();
				if ($linkedOrder) {
					if (!CustomizedOrderSyncService::canCustomerEdit($linkedOrder)) {
						DB::rollBack();
						return response()->json([
							'status' => false,
							'message' => 'This order is currently being processed and cannot be modified directly.'
						], 422);
					}

					$syncResult = CustomizedOrderSyncService::syncDraftToActualOrder(
						$tempOrder,
						$linkedOrder,
						$customizedItems,
						[
							'subtotal' => $subTotal,
							'shipping' => $shipping,
							'discount_amount' => $discountAmount,
							'discount_type' => $discountType,
							'discount_val' => $discountVal,
						],
						$request->input('expected_updated_at')
					);

					if (!$syncResult['status']) {
						DB::rollBack();
						return response()->json([
							'status' => false,
							'message' => $syncResult['message']
						], $syncResult['code'] ?? 500);
					}
				}

				$customizedOrder['temporary_order_id'] = $tempOrder->id;
			}

			// Append to existing or create new for session
			$currentCustomItems = array_values(array_filter(session('customized_items', []), function ($item) {
				return !$this->isBlankCustomizedItemRow((array) $item);
			}));
			foreach ($customizedOrder['items'] as $item) {
				$item['customer'] = $customizedOrder['customer'];
				$item['request_type'] = $customizedOrder['type'];
				$item['address_title'] = $customizedOrder['customer']['address_title'] ?? null;
				if ($tempOrder) {
					$item['temporary_order_id'] = $tempOrder->id;
				}
				$currentCustomItems[] = $item;
			}

			session(['customized_items' => $currentCustomItems]);
			$customizedOrder = $this->sanitizeCustomizedOrderDetails($customizedOrder);
			if (empty($customizedOrder['items'])) {
				session()->forget('customized_order_details');
				session()->forget('customized_items');
				DB::commit();
				return response()->json(['status' => true, 'message' => trans('web.customized-message-success')]);
			}

			session(['customized_order_details' => $customizedOrder]);
			if (Auth::check() && (Auth::user()->id == config('config.store_admin_id') || (isset(Auth::user()->user_type) && Auth::user()->user_type == "physical_store_user"))) {
				session()->forget('address_selected');
			}

			DB::commit();

			return response()->json([
				'status' => true,
				'message' => trans('web.customized-message-success'),
				'data' => [
					'temporary_order_id' => $tempOrder ? $tempOrder->id : null,
					'formatted_number' => $tempOrder ? $tempOrder->formatted_document_number : null,
				]
			]);
		} catch (\Exception $e) {
			DB::rollBack();
			return response()->json([
				'status' => false,
				'message' => 'Failed to save draft order: ' . $e->getMessage(),
			], 500);
		}
	}

	public function updateCustomizedOrderQuantity(\Illuminate\Http\Request $request)
	{
		$validator = \Validator::make($request->all(), [
			'index' => 'required|integer|min:0',
			'quantity' => 'required|integer|min:1',
		]);

		if ($validator->fails()) {
			return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
		}

		$customizedOrder = session('customized_order_details');
		if (empty($customizedOrder) || empty($customizedOrder['items'])) {
			return response()->json(['status' => false, 'message' => 'Customized order not found']);
		}

		$index = (int) $request->index;
		$quantity = (int) $request->quantity;
		$quantity = max(1, $quantity);

		$items = array_values($customizedOrder['items']);
		if (!isset($items[$index])) {
			return response()->json(['status' => false, 'message' => 'Customized order item not found']);
		}

		$items[$index]['quantity'] = $quantity;
		$price = floatval($items[$index]['price'] ?? 0);
		$items[$index]['total'] = round($price * $quantity, 3);
		$customizedOrder['items'] = $items;

		$subTotal = 0;
		foreach (($customizedOrder['items'] ?? []) as $item) {
			$subTotal += floatval($item['total'] ?? 0);
		}

		$shipping = floatval($customizedOrder['shipping'] ?? 0);
		$discountType = $customizedOrder['discount_type'] ?? '';
		$discountVal = floatval($customizedOrder['discount_val'] ?? 0);
		$discountAmount = 0;

		if ($discountType === 'percentage') {
			$discountAmount = ($subTotal * $discountVal) / 100;
		} elseif ($discountType === 'flat') {
			$discountAmount = $discountVal;
		}

		$discountAmount = min($discountAmount, $subTotal);
		$grandTotal = max(0, $subTotal + $shipping - $discountAmount);
		$advance = floatval($customizedOrder['payment']['advance'] ?? 0);
		$pending = max(0, $grandTotal - $advance);

		$customizedOrder['calculation'] = [
			'sub_total' => $subTotal,
			'shipping' => $shipping,
			'discount_type' => $discountType,
			'discount_value' => $discountVal,
			'discount_amount' => $discountAmount,
			'grand_total' => $grandTotal,
			'advance' => $advance,
			'pending' => $pending,
		];

		$customizedOrder = $this->sanitizeCustomizedOrderDetails($customizedOrder);
		if (empty($customizedOrder['items'])) {
			session()->forget('customized_order_details');
			session()->forget('customized_items');
			return response()->json([
				'status' => false,
				'message' => 'Customized order item not found'
			]);
		}

		session(['customized_order_details' => $customizedOrder]);

		if ($request->expectsJson() || $request->ajax()) {
			return response()->json([
				'status' => true,
				'message' => trans('web.customized-message-success'),
				'data' => [
					'quantity' => $quantity,
					'item_total' => round($price * $quantity, 3),
					'sub_total' => $subTotal,
					'grand_total' => $grandTotal,
					'pending' => $pending,
				]
			]);
		}

		return redirect()->back();
	}

	private function storeCustomizedReferenceImage($file, $existingPath = null)
	{
		$filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
		$filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $filename);
		$filename = trim($filename, '_');
		$filename = $filename ?: 'reference_image';

		$fileNameToStore = $filename . '_' . time() . '.' . $file->getClientOriginalExtension();
		$directory = public_path('storage/customized');
		if (!is_dir($directory)) {
			mkdir($directory, 0755, true);
		}

		$file->move($directory, $fileNameToStore);
		$path = 'customized/' . $fileNameToStore;

		$existingPath = $this->normalizeCustomizedImagePath($existingPath);
		if ($path && $existingPath) {
			$this->deleteCustomizedImageFile($existingPath);
		}

		return $path;
	}

	private function sanitizeCustomizedOrderDetails(array $customizedOrder): array
	{
		$items = $customizedOrder['items'] ?? [];
		$customizedOrder['items'] = [];

		foreach ($items as $item) {
			if ($this->isBlankCustomizedItemRow($item)) {
				continue;
			}

			$customizedOrder['items'][] = $item;
		}

		$customizedOrder['items'] = array_values($customizedOrder['items']);

		return $customizedOrder;
	}

	private function isBlankCustomizedItem($request, $key): bool
	{
		$uploadedFiles = $request->file('custom_item_image', []);
		$existingImages = $request->custom_item_existing_image ?? [];

		if (!empty($uploadedFiles[$key]) || !empty($existingImages[$key])) {
			return false;
		}

		$textFields = [
			$request->input("custom_item_code.$key", ''),
			$request->input("custom_product_title.$key", ''),
			$request->input("custom_desc.$key", ''),
			$request->input("custom_color.$key", ''),
			$request->input("custom_size.$key", ''),
		];

		foreach ($textFields as $field) {
			if (trim((string) $field) !== '') {
				return false;
			}
		}

		$numericFields = [
			$request->input("custom_price.$key", ''),
			$request->input("custom_qty.$key", ''),
		];

		foreach ($numericFields as $field) {
			if (is_numeric($field) && (float) $field > 0) {
				return false;
			}
		}

		return true;
	}

	private function isBlankCustomizedItemRow(array $item): bool
	{
		$textFields = [
			$item['item_code'] ?? '',
			$item['product_title'] ?? '',
			$item['description'] ?? '',
			$item['color'] ?? '',
			$item['size'] ?? '',
			$item['image'] ?? '',
		];

		foreach ($textFields as $field) {
			if (trim((string) $field) !== '') {
				return false;
			}
		}

		$numericFields = [
			$item['price'] ?? '',
			$item['quantity'] ?? '',
		];

		foreach ($numericFields as $field) {
			if (is_numeric($field) && (float) $field > 0) {
				return false;
			}
		}

		return true;
	}

	private function getMeaningfulCustomizedItemIndexes(\Illuminate\Http\Request $request): array
	{
		$indexes = [];

		foreach ([
			$request->input('custom_item_code', []),
			$request->input('custom_product_title', []),
			$request->input('custom_desc', []),
			$request->input('custom_color', []),
			$request->input('custom_size', []),
			$request->input('custom_price', []),
			$request->input('custom_qty', []),
			$request->input('custom_item_existing_image', []),
			$request->file('custom_item_image', []),
		] as $group) {
			if (is_array($group)) {
				$indexes = array_merge($indexes, array_keys($group));
			}
		}

		$indexes = array_values(array_unique($indexes));
		sort($indexes);

		return array_values(array_filter($indexes, function ($index) use ($request) {
			return $this->hasMeaningfulCustomizedItemValue($request, $index);
		}));
	}

	private function hasMeaningfulCustomizedItemValue(\Illuminate\Http\Request $request, $index): bool
	{
		$uploadedFiles = $request->file('custom_item_image', []);
		if (!empty($uploadedFiles[$index])) {
			return true;
		}

		$existingImages = $request->input('custom_item_existing_image', []);
		if (!empty($existingImages[$index])) {
			return true;
		}

		$textFields = [
			$request->input("custom_item_code.$index", ''),
			$request->input("custom_product_title.$index", ''),
			$request->input("custom_desc.$index", ''),
			$request->input("custom_color.$index", ''),
			$request->input("custom_size.$index", ''),
		];

		foreach ($textFields as $field) {
			if (trim((string) $field) !== '') {
				return true;
			}
		}

		$numericFields = [
			$request->input("custom_price.$index", ''),
			$request->input("custom_qty.$index", ''),
		];

		foreach ($numericFields as $field) {
			if (is_numeric($field) && (float) $field > 0) {
				return true;
			}
		}

		return false;
	}

	private function buildMeaningfulCustomizedItemValidationRules(array $activeItemIndexes): array
	{
		$rules = [];

		foreach ($activeItemIndexes as $index) {
			$rules["custom_qty.$index"] = 'required|integer|min:1';
			$rules["custom_price.$index"] = 'nullable|numeric|min:0';
			$rules["custom_item_code.$index"] = 'nullable|string';
			$rules["custom_product_title.$index"] = 'nullable|string';
			$rules["custom_desc.$index"] = 'nullable|string';
			$rules["custom_color.$index"] = 'nullable|string';
			$rules["custom_size.$index"] = 'nullable|string';
			$rules["custom_item_existing_image.$index"] = 'nullable|string';
			$rules["custom_item_image.$index"] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
		}

		return $rules;
	}

	private function deleteObsoleteCustomizedImages(array $previousPaths, array $retainedPaths)
	{
		$pathsToDelete = array_diff(
			array_filter($previousPaths),
			array_filter($retainedPaths)
		);

		foreach ($pathsToDelete as $path) {
			$this->deleteCustomizedImageFile($path);
		}
	}

	private function normalizeCustomizedImagePath($path)
	{
		if (!$path) {
			return null;
		}

		$path = str_replace('\\', '/', $path);
		return ltrim(preg_replace('/^public\//', '', $path), '/');
	}

	private function deleteCustomizedImageFile($path)
	{
		$path = $this->normalizeCustomizedImagePath($path);
		if (!$path) {
			return;
		}

		$publicFile = public_path('storage/' . $path);
		if (file_exists($publicFile)) {
			@unlink($publicFile);
		}

		$legacyStoragePath = 'public/' . $path;
		if (Storage::disk('local')->exists($legacyStoragePath)) {
			Storage::disk('local')->delete($legacyStoragePath);
		}
	}

    public function getCustomerDetails(\Illuminate\Http\Request $request) {
        $phone = $request->phone;
        $email = $request->email;

        $user = null;
        if($phone) {
             $user = \App\User::where('mobile', $phone)->first();
        }
        if(!$user && $email) {
             $user = \App\User::where('email', $email)->first();
        }

		if($user) {
			 // Get default address
			 $address = $user->getUserDefaultAddress();

			 return response()->json([
				 'status' => true,
				 'data' => [
					'name' => trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
					'email' => $user->email,
					'phone' => $user->mobile,
					'address' => $address
				 ]
			 ]);
		}

        return response()->json(['status' => false]);
    }

    public function removeCustomizedOrder() {
        session()->forget('customized_items');
        session()->forget('customized_order_details');
        return response()->json(['status' => true]);
    }

	public function getCustomerAddressDetails(\Illuminate\Http\Request $request)
	{
		$phone = $request->phone;
		$email = $request->email;

		$user = null;

		if ($phone) {
			$user = \App\User::where('mobile', $phone)->first();
		}

		if (!$user && $email) {
			$user = \App\User::where('email', $email)->first();
		}

		if ($user) {

			$pickupUser = \App\User::where('pickupstore', 1)->pluck('id');

			$address = \App\UserModel\UserAddress::where('user_id', $user->id)->where('is_active', 1);
			if ($pickupUser) {
				$address->orWhereIn('user_id', $pickupUser)->where('is_active', 1);
			}
			$addresses = $address->orderBy('pickupstore', 'desc')->orderBy('created_at', 'desc')->get();

			$defaultAddress = $addresses->where('is_default', 1)->first();

			return response()->json([
				'status' => true,
				'data' => [
					'name' => trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
					'email' => $user->email,
					'phone' => $user->mobile,
					'addresses' => $addresses,
					'default_address' => $defaultAddress,
				]
			]);
		}

		return response()->json(['status' => false]);
	}

	public function getPendingTemporaryOrders()
	{
		$user = Auth::user();
		if (!$user) {
			return response()->json(['status' => false, 'message' => 'Unauthenticated', 'data' => []], 401);
		}

		$drafts = TemporaryOrder::where('user_id', $user->id)
			->pending()
			->orderBy('id', 'desc')
			->get();

		$data = $drafts->map(function ($draft) {
			return [
				'id' => $draft->id,
				'type' => $draft->type,
				'formatted_number' => $draft->formatted_document_number,
				'customer_name' => $draft->customer_name,
				'created_at' => $draft->created_at ? $draft->created_at->format('d M Y, h:i A') : '',
				'grand_total' => $draft->grand_total,
			];
		});

		return response()->json(['status' => true, 'data' => $data]);
	}

	public function getTemporaryOrderDetail($id)
	{
		$user = Auth::user();
		if (!$user) {
			return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
		}

		$draft = TemporaryOrder::with('details')
			->where('id', $id)
			->where('user_id', $user->id)
			->where('status', 'pending')
			->first();

		if (!$draft) {
			return response()->json(['status' => false, 'message' => 'Draft order not found or unauthorized'], 404);
		}

		$items = [];
		foreach ($draft->details as $detail) {
			$normalizedImg = $this->normalizeCustomizedImagePath($detail->image);
			$items[] = [
				'id' => $detail->id,
				'product_id' => $detail->product_id,
				'item_code' => $detail->item_code ?? '',
				'product_title' => $detail->product_name ?? '',
				'description' => $detail->description ?? '',
				'color' => $detail->color ?? '',
				'size' => $detail->size ?? '',
				'price' => (float)$detail->price,
				'quantity' => (int)$detail->quantity,
				'total' => (float)$detail->total_price,
				'image' => $normalizedImg,
				'image_url' => !empty($normalizedImg) ? asset(\Illuminate\Support\Facades\Storage::url($normalizedImg)) : asset(\Illuminate\Support\Facades\Storage::url('default.png')),
			];
		}

		$customer = [
			'phone' => $draft->customer_phone,
			'email' => $draft->customer_email,
			'name' => $draft->customer_name,
			'country_id' => $draft->country_id,
			'city' => $draft->city,
			'city_id' => $draft->city_id,
			'state' => $draft->state_or_province_code,
			'state_or_province_code' => $draft->state_or_province_code,
			'pin_code' => $draft->pin_code,
			'block' => $draft->block,
			'street' => $draft->street,
			'house_number' => $draft->house_number,
			'floor' => $draft->floor,
			'address_detail' => $draft->address_detail,
			'address_url' => $draft->address_url,
			'note' => $draft->note,
			'address_title_text' => $draft->address_title_text,
			'customer_address_id' => $draft->customer_address_id,
		];

		$linkedOrder = $draft->getLinkedOrder();
		$isEditable = true;
		$orderId = null;
		$orderStatus = null;
		$totalPaid = 0.0;
		$pendingAmount = (float)$draft->pending_amount;
		$excessCredit = 0.0;

		if ($linkedOrder) {
			$orderId = $linkedOrder->id;
			$orderStatus = $linkedOrder->order_status;
			$isEditable = CustomizedOrderSyncService::canCustomerEdit($linkedOrder);
			$calc = PaymentCalculationService::calculateOrderPayments($linkedOrder);
			$totalPaid = $calc['total_paid'];
			$pendingAmount = $calc['pending_amount'];
			$excessCredit = max(0.0, round($totalPaid - $calc['total_amount'], 3));
		}

		$advanceVal = ($totalPaid > 0) ? $totalPaid : (float)$draft->advance_price;

		$calculation = [
			'sub_total' => (float)$draft->subtotal,
			'shipping' => (float)$draft->shipping_price,
			'discount_type' => $draft->discount_type,
			'discount_value' => (float)$draft->discount_val,
			'discount_amount' => (float)$draft->discount_amount,
			'grand_total' => (float)$draft->grand_total,
			'advance' => $advanceVal,
			'paid' => $totalPaid,
			'pending' => $pendingAmount,
			'excess_credit' => $excessCredit,
		];

		$payment = [
			'type' => $draft->payment_type,
			'advance' => $advanceVal,
			'paid' => $totalPaid,
			'pending' => $pendingAmount,
		];

		$paymentState = PaymentCalculationService::getPaymentState($draft, $linkedOrder);

		$data = [
			'id' => $draft->id,
			'type' => $draft->type,
			'formatted_number' => $draft->formatted_document_number,
			'customer' => $customer,
			'calculation' => $calculation,
			'items' => $items,
			'shipping' => (float)$draft->shipping_price,
			'discount_type' => $draft->discount_type,
			'discount_val' => (float)$draft->discount_val,
			'payment' => $payment,
			'payment_state' => $paymentState,
			'is_advance_payment_done' => $paymentState['advance_completed'] ? 1 : 0,
			'can_generate_pending_link' => $paymentState['can_generate_pending_link'],
			'temporary_order_id' => $draft->id,
			'order_id' => $orderId,
			'order_status' => $orderStatus,
			'is_editable' => $isEditable,
			'last_updated_at' => $draft->updated_at ? $draft->updated_at->toDateTimeString() : null,
		];

		return response()->json(['status' => true, 'data' => $data]);
	}
}


