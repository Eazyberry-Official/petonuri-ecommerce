@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Create New Slide</h3>
            <ul class="breadcrumbs flex items-center flex-wrap gap10">
                <li><a href="{{ route('admin.index') }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.slide.add') }}"><div class="text-tiny">Slides</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">New Slide</div></li>
            </ul>
        </div>

        <div class="wg-box">
            <form class="form-new-product form-style-1" action="{{ route('admin.slide.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <fieldset class="name">
                    <div class="body-title">Tagline <span class="tf-color-1">*</span></div>
                    <input type="text" class="flex-grow" name="tagline" placeholder="Tagline" required value="{{ old('tagline') }}">
                    @error('tagline')<span class="alert alert-danger text-center">{{ $message }}</span>@enderror
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">Title <span class="tf-color-1">*</span></div>
                    <input type="text" class="flex-grow" name="title" placeholder="Title" required value="{{ old('title') }}">
                    @error('title')<span class="alert alert-danger text-center">{{ $message }}</span>@enderror
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">Subtitle <span class="tf-color-1">*</span></div>
                    <input type="text" class="flex-grow" name="subtitle" placeholder="Subtitle" required value="{{ old('subtitle') }}">
                    @error('subtitle')<span class="alert alert-danger text-center">{{ $message }}</span>@enderror
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">Link <span class="tf-color-1">*</span></div>
                    <input type="text" class="flex-grow" name="link" placeholder="Link" required value="{{ old('link') }}">
                    @error('link')<span class="alert alert-danger text-center">{{ $message }}</span>@enderror
                </fieldset>

                <fieldset>
                    <div class="body-title">Upload Image <span class="tf-color-1">*</span></div>
                    <div class="upload-image flex-grow">
                        <div class="item" id="imgpreview" style="display:none;">
                            <img src="" class="effects" alt="Preview" />
                        </div>
                        <div class="item up-load">
                            <label class="uploadfile" for="myFile">
                                <span class="icon"><i class="icon-upload-cloud"></i></span>
                                <span class="body-text">Drop your image here or <span class="tf-color">click to browse</span></span>
                                <input type="file" id="myFile" name="image" accept="image/*">
                            </label>
                        </div>
                    </div>
                    @error('image')<span class="alert alert-danger text-center">{{ $message }}</span>@enderror
                </fieldset>

                <fieldset class="category">
                    <div class="body-title">Status</div>
                    <div class="select flex-grow">
                        <select name="status">
                            <option>Select</option>
                            <option value="1" @if(old('status') == '1') selected @endif>Active</option>
                            <option value="0" @if(old('status') == '0') selected @endif>Inactive</option>
                        </select>
                    </div>
                    @error('status')<span class="alert alert-danger text-center">{{ $message }}</span>@enderror
                </fieldset>

                <div class="bot mt-4">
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
    $(function () {
        $('#myFile').on("change", function () {
            const [file] = this.files;
            if (file) {
                const preview = $('#imgpreview');
                $('#imgpreview img').attr('src', URL.createObjectURL(file));
                preview.show();
            }
        });
    });
</script>
@endpush