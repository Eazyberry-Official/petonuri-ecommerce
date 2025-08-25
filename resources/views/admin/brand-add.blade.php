@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Add New Brand</h3>
            <ul class="breadcrumbs flex items-center gap10">
                <li><a href="{{ route('admin.index') }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.brands') }}"><div class="text-tiny">Brands</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">New Brand</div></li>
            </ul>
        </div>

        <div class="wg-box">
            <form class="form-new-product form-style-1" 
                  action="{{ route('admin.brand.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <fieldset class="name">
                    <div class="body-title">Brand Name <span class="tf-color-1">*</span></div>
                    <input type="text" 
                           name="name" 
                           placeholder="Enter brand name" 
                           class="flex-grow" 
                           required 
                           value="{{ old('name') }}" 
                           oninput="updateSlugFromName()">
                    @error('name') 
                        <span class="alert alert-danger text-center d-block">{{ $message }}</span> 
                    @enderror
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">Brand Slug <span class="tf-color-1">*</span></div>
                    <input type="text" 
                           name="slug" 
                           placeholder="Auto-generated slug" 
                           class="flex-grow" 
                           required 
                           value="{{ old('slug') }}">
                    @error('slug') 
                        <span class="alert alert-danger text-center d-block">{{ $message }}</span> 
                    @enderror
                </fieldset>

                <fieldset>
                    <div class="body-title">Upload Image <span class="tf-color-1">*</span></div>
                    <div class="upload-image flex-grow">
                        <div class="item" id="imgpreview" style="display: none;">
                            <img src="#" class="effect8" alt="Preview" onerror="this.style.display='none'">
                        </div>
                        <div class="item up-load">
                            <label class="uploadfile" for="myFile">
                                <span class="icon"><i class="icon-upload-cloud"></i></span>
                                <span class="body-text">Drop your image here or <span class="tf-color">click to browse</span></span>
                                <input type="file" id="myFile" name="image" accept="image/*" required>
                            </label>
                        </div>
                    </div>
                    @error('image') 
                        <span class="alert alert-danger text-center d-block">{{ $message }}</span> 
                    @enderror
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

@push('scripts')
<script>
    function StringToSlug(text){
        return text.toLowerCase()
                   .replace(/[^\w\s-]/g, '')
                   .trim()
                   .replace(/\s+/g, '-')
                   .replace(/--+/g, '-');
    }

    function updateSlugFromName() {
        const nameField = document.querySelector("input[name='name']");
        const slugField = document.querySelector("input[name='slug']");
        if (nameField && slugField) {
            slugField.value = StringToSlug(nameField.value);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const imageInput = document.getElementById('myFile');
        const imgPreview = document.getElementById('imgpreview');
        const imgTag = imgPreview.querySelector('img');

        imageInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.type.startsWith('image/')) {
                imgTag.src = URL.createObjectURL(file);
                imgPreview.style.display = 'block';
            } else {
                imgTag.src = '';
                imgPreview.style.display = 'none';
            }
        });
    });
</script>
@endpush