@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Edit Coupon</h3>
            <ul class="breadcrumbs flex items-center gap10">
                <li><a href="{{ route('admin.index') }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.coupons') }}"><div class="text-tiny">Coupons</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Edit Coupon</div></li>
            </ul>
        </div>

        <div class="wg-box">
            <form class="form-new-product form-style-1" method="POST" action="{{ route('admin.coupon.update') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $coupon->id }}" />

                <fieldset class="name">
                    <div class="body-title">Coupon Code <span class="tf-color-1">*</span></div>
                    <input type="text" name="code" placeholder="Coupon Code" class="flex-grow" required value="{{ old('code', $coupon->code) }}">
                    @error('code') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror
                </fieldset>

                <fieldset class="category">
                    <div class="body-title">Coupon Type <span class="tf-color-1">*</span></div>
                    <div class="select flex-grow">
                        <select name="type" required>
                            <option value="">Select</option>
                            <option value="fixed" {{ old('type', $coupon->type) == 'fixed' ? 'selected' : '' }}>Fixed</option>
                            <option value="percent" {{ old('type', $coupon->type) == 'percent' ? 'selected' : '' }}>Percent</option>
                        </select>
                    </div>
                    @error('type') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">Value <span class="tf-color-1">*</span></div>
                    <input type="text" name="value" placeholder="Coupon Value" class="flex-grow" required value="{{ old('value', $coupon->value) }}">
                    @error('value') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">Cart Value <span class="tf-color-1">*</span></div>
                    <input type="text" name="cart_value" placeholder="Cart Value" class="flex-grow" required value="{{ old('cart_value', $coupon->cart_value) }}">
                    @error('cart_value') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">Expiry Date <span class="tf-color-1">*</span></div>
                    <input type="date" name="expiry_date" class="flex-grow" required value="{{ old('expiry_date', $coupon->expiry_date) }}">
                    @error('expiry_date') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror
                </fieldset>

                <div class="bot mt-4">
                    <div></div>
                    <button type="submit" class="tf-button w208">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection