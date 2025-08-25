@extends('layouts.admin')
@section('content')

<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Category Information</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index') }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.categories') }}"><div class="text-tiny">Categories</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Edit Category</div></li>
            </ul>
        </div>

        <div class="wg-box">
            <form class="form-new-product form-style-1" 
                  action="{{ route('admin.category.update') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf
                @method("PUT")
                <input type="hidden" name="id" value="{{ $category->id }}" />

                {{-- Name --}}
                <fieldset class="name">
                    <div class="body-title">Category Name <span class="tf-color-1">*</span></div>
                    <input class="flex-grow" 
                           type="text" 
                           placeholder="Category name" 
                           name="name"
                           value="{{ $category->name }}" 
                           required 
                           oninput="updateSlugFromName()">
                </fieldset>
                @error('name') 
                    <span class="alert alert-danger text-center d-block">{{ $message }}</span> 
                @enderror

                {{-- Slug --}}
                <fieldset class="name">
                    <div class="body-title">Category Slug <span class="tf-color-1">*</span></div>
                    <input class="flex-grow" 
                           type="text" 
                           placeholder="Category Slug" 
                           name="slug"
                           value="{{ $category->slug }}" 
                           required>
                </fieldset>
                @error('slug') 
                    <span class="alert alert-danger text-center d-block">{{ $message }}</span> 
                @enderror

                {{-- Image --}}
                <fieldset>
                    <div class="body-title">Upload Image <span class="tf-color-1">*</span></div>
                    <div class="upload-image flex-grow">
                        @if($category->image)
                            <div class="item" id="imgpreview">
                                <img src="{{ asset('uploads/categories/' . $category->image) }}" class="effect8" alt="Preview">
                            </div>
                        @else
                            <div class="item" id="imgpreview" style="display:none">
                                <img src="#" class="effect8" alt="Preview" onerror="this.style.display='none'">
                            </div>
                        @endif
                        <div id="upload-file" class="item up-load">
                            <label class="uploadfile" for="myFile">
                                <span class="icon"><i class="icon-upload-cloud"></i></span>
                                <span class="body-text">Drop your images here or <span class="tf-color">click to browse</span></span>
                                <input type="file" id="myFile" name="image" accept="image/*">
                            </label>
                        </div>
                    </div>
                </fieldset>
                @error('image') 
                    <span class="alert alert-danger text-center d-block">{{ $message }}</span> 
                @enderror

                {{-- Submit --}}
                <div class="bot">
                    <div></div>
                    <button class="tf-button w208" type="submit">Save</button>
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

    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('myFile');
        const imgPreview = document.getElementById('imgpreview');
        const imgTag = imgPreview.querySelector('img');

        imageInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.type.startsWith('image/')) {
                const url = URL.createObjectURL(file);
                imgTag.src = url;
                imgPreview.style.display = 'block';
            } else {
                imgTag.src = '';
                imgPreview.style.display = 'none';
            }
        });
    });
</script>
@endpush