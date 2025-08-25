@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Edit Slide</h3>
            <ul class="breadcrumbs flex items-center flex-wrap gap10">
                <li><a href="{{ route('admin.index') }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.slide.add') }}"><div class="text-tiny">Slides</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Edit Slide</div></li>
            </ul>
        </div>

        <div class="wg-box">
            <form class="form-new-product form-style-1" action="{{ route('admin.slide.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $slide->id }}" />

                <fieldset class="name">
                    <div class="body-title">Tagline <span class="tf-color-1">*</span></div>
                    <input type="text" class="flex-grow" name="tagline" placeholder="Tagline" required value="{{ $slide->tagline }}">
                    @error('tagline')<span class="alert alert-danger text-center">{{ $message }}</span>@enderror
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">Title <span class="tf-color-1">*</span></div>
                    <input type="text" class="flex-grow" name="title" placeholder="Title" required value="{{ $slide->title }}">
                    @error('title')<span class="alert alert-danger text-center">{{ $message }}</span>@enderror
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">Subtitle <span class="tf-color-1">*</span></div>
                    <input type="text" class="flex-grow" name="subtitle" placeholder="Subtitle" required value="{{ $slide->subtitle }}">
                    @error('subtitle')<span class="alert alert-danger text-center">{{ $message }}</span>@enderror
                </fieldset>

                <fieldset class="name">
                    <div class="body-title">Link <span class="tf-color-1">*</span></div>
                    <input type="text" class="flex-grow" name="link" placeholder="Link" required value="{{ $slide->link }}">
                    @error('link')<span class="alert alert-danger text-center">{{ $message }}</span>@enderror
                </fieldset>

                <fieldset>
                    <div class="body-title">Upload Image <span class="tf-color-1">*</span></div>
                    <div class="upload-image flex-grow">
                        @if ($slide->image)
                        <div class="item" id="imgpreview">
                            <img src="{{ asset('uploads/slides/' . $slide->image) }}" class="effects" alt="Slide Image">
                        </div>
                        @endif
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
                            <option value="1" {{ $slide->status == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $slide->status == '0' ? 'selected' : '' }}>Inactive</option>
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
                if (preview.length === 0) {
                    $('<div class="item" id="imgpreview"><img src="' + URL.createObjectURL(file) + '" class="effects" alt="Preview"></div>')
                        .insertBefore('.up-load');
                } else {
                    $('#imgpreview img').attr('src', URL.createObjectURL(file));
                    preview.show();
                }
            }
        });
    });
</script>
@endpush