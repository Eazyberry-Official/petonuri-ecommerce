@extends('layouts.admin')
@section('content')

<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Edit Product</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index') }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.products') }}"><div class="text-tiny">Products</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Edit Product</div></li>
            </ul>
        </div>

        <form class="tf-section-2 form-add-product" method="POST" action="{{ route('admin.product.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ $product->id }}" />

            <div class="wg-box">
                {{-- Name --}}
                <fieldset class="name">
                    <div class="body-title mb-10">Product name <span class="tf-color-1">*</span></div>
                    <input class="mb-10" type="text" placeholder="Enter product name" name="name" value="{{ old('name', $product->name) }}" maxlength="100" required>
                    <div class="text-tiny">Do not exceed 100 characters.</div>
                </fieldset>
                @error('name') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror

                {{-- Slug --}}
                <fieldset class="name">
                    <div class="body-title mb-10">Slug <span class="tf-color-1">*</span></div>
                    <input class="mb-10" type="text" placeholder="Enter product slug" name="slug" value="{{ old('slug', $product->slug) }}" maxlength="100" required>
                </fieldset>
                @error('slug') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror

                {{-- Category and Brand --}}
                <div class="gap22 cols">
                    <fieldset class="category">
                        <div class="body-title mb-10">Category <span class="tf-color-1">*</span></div>
                        <div class="select">
                            <select name="category_id" required>
                                <option disabled>Choose category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? "selected" : "" }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </fieldset>
                    @error('category_id') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror

                    <fieldset class="brand">
                        <div class="body-title mb-10">Brand <span class="tf-color-1">*</span></div>
                        <div class="select">
                            <select name="brand_id" required>
                                <option disabled>Choose brand</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? "selected" : "" }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </fieldset>
                    @error('brand_id') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror
                </div>

                {{-- Short Description --}}
                <fieldset class="shortdescription">
                    <div class="body-title mb-10">Short Description <span class="tf-color-1">*</span></div>
                    <textarea class="mb-10 ht-150" name="short_description" maxlength="255" required>{{ old('short_description', $product->short_description) }}</textarea>
                </fieldset>
                @error('short_description') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror

                {{-- Description --}}
                <fieldset class="description">
                    <div class="body-title mb-10">Description <span class="tf-color-1">*</span></div>
                    <textarea class="mb-10" name="description" maxlength="1000" required>{{ old('description', $product->description) }}</textarea>
                </fieldset>
                @error('description') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror
            </div>

            <div class="wg-box">
                {{-- Main Image --}}
                <fieldset>
                    <div class="body-title">Upload Image <span class="tf-color-1">*</span></div>
                    <div class="upload-image flex-grow">
                        @if($product->image)
                            <div class="item" id="imgpreview">
                                <img src="{{ asset('uploads/products/' . $product->image) }}" class="effect8" alt="{{ $product->name }}">
                            </div>
                        @endif
                        <div id="upload-file" class="item up-load">
                            <label class="uploadfile" for="myFile">
                                <span class="icon"><i class="icon-upload-cloud"></i></span>
                                <span class="body-text">Drop your image or <span class="tf-color">click to browse</span></span>
                                <input type="file" id="myFile" name="image" accept="image/*">
                            </label>
                        </div>
                    </div>
                </fieldset>
                @error('image') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror

                {{-- Gallery Images --}}
                <fieldset>
                    <div class="body-title mb-10">Upload Gallery Images</div>
                    <div class="upload-image mb-16">
                        @if($product->images)
                            @foreach(explode(',', $product->images) as $img)
                                <div class="item gitems">
                                    <img src="{{ asset('uploads/products/' . trim($img)) }}" alt="">
                                </div>
                            @endforeach
                        @endif
                        <div id="galUpload" class="item up-load">
                            <label class="uploadfile" for="gFile">
                                <span class="icon"><i class="icon-upload-cloud"></i></span>
                                <span class="text-tiny">Drop gallery images or <span class="tf-color">click to browse</span></span>
                                <input type="file" id="gFile" name="images[]" accept="image/*" multiple>
                            </label>
                        </div>
                    </div>
                </fieldset>
                @error('images') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror

                {{-- Pricing --}}
                <div class="cols gap22">
                    <fieldset class="name">
                        <div class="body-title mb-10">Regular Price <span class="tf-color-1">*</span></div>
                        <input type="text" name="regular_price" value="{{ old('regular_price', $product->regular_price) }}" maxlength="10" oninput="cleanNumberInput(this)" required>
                    </fieldset>
                    @error('regular_price') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror

                    <fieldset class="name">
                        <div class="body-title mb-10">Sale Price <span class="tf-color-1">*</span></div>
                        <input type="text" name="sales_price" value="{{ old('sales_price', $product->sales_price) }}" maxlength="10" oninput="cleanNumberInput(this)" required>
                    </fieldset>
                    @error('sales_price') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror
                </div>

                {{-- SKU & Quantity --}}
                <div class="cols gap22">
                    <fieldset class="name">
                        <div class="body-title mb-10">SKU <span class="tf-color-1">*</span></div>
                        <input type="text" name="SKU" value="{{ old('SKU', $product->SKU) }}" maxlength="30" required>
                    </fieldset>
                    @error('SKU') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror

                    <fieldset class="name">
                        <div class="body-title mb-10">Quantity <span class="tf-color-1">*</span></div>
                        <input type="text" name="quantity" value="{{ old('quantity', $product->quantity) }}" maxlength="6" oninput="cleanNumberInput(this)" required>
                    </fieldset>
                    @error('quantity') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror
                </div>

                {{-- Stock & Featured --}}
                <div class="cols gap22">
                    <fieldset class="name">
                        <div class="body-title mb-10">Stock</div>
                        <div class="select mb-10">
                            <select name="stock_status">
                                <option value="instock" {{ $product->stock_status == "instock" ? "selected" : "" }}>In Stock</option>
                                <option value="outofstock" {{ $product->stock_status == "outofstock" ? "selected" : "" }}>Out of Stock</option>
                            </select>
                        </div>
                    </fieldset>
                    @error('stock_status') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror

                    <fieldset class="name">
                        <div class="body-title mb-10">Featured</div>
                        <div class="select mb-10">
                            <select name="featured">
                                <option value="0" {{ $product->featured == "0" ? "selected" : "" }}>No</option>
                                <option value="1" {{ $product->featured == "1" ? "selected" : "" }}>Yes</option>
                            </select>
                        </div>
                    </fieldset>
                    @error('featured') <span class="alert alert-danger text-center">{{ $message }}</span> @enderror
                </div>

                <div class="cols gap10">
                    <button class="tf-button w-full" type="submit">Update product</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function(){
        $('#myFile').on("change", function() {
            const [file] = this.files;
            if(file){
                if (!$('#imgpreview').length) {
                    $(this).before('<div class="item" id="imgpreview"><img class="effect8" /></div>');
                }
                $('#imgpreview img').attr('src', URL.createObjectURL(file));
                $('#imgpreview').show();
            }
        });

        $('#gFile').on("change", function() {
            const files = this.files;
            $.each(files, function(_, file){
                $("#galUpload").prepend('<div class="item gitems"><img src="' + URL.createObjectURL(file) + '" /></div>');
            });
        });

        $("input[name='name']").on('input', function(){
            $("input[name='slug']").val(StringToSlug($(this).val()));
        });
    });

    function StringToSlug(text) {
        return text.toLowerCase()
            .replace(/[^\w ]+/g, '')
            .replace(/ +/g, '-');
    }

    function cleanNumberInput(input) {
        input.value = input.value.replace(/[^0-9]/g, '');
    }
</script>
@endpush