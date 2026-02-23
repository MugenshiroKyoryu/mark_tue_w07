@extends('layouts.app')

@section('title', 'Edit Tag')

@section('content')
<div class="w-2/3 mx-auto my-10">

    <h2 class="text-2xl font-bold text-center mb-6">
        Edit Tag
    </h2>

    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8">

        <form action="{{ route('tag.update', $tag->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Title Description
                </label>

                <input
                    type="text"
                    name="tag_name"
                    value="{{ old('tag_name', $tag->tag_name) }}"
                    placeholder="Title Description"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('tag_name') border-red-500 @enderror"
                >

                @error('tag_name')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- ปุ่ม Back ซ้าย / Submit ขวา --}}
            <div class="flex items-center justify-between mt-6">

                <a
                    href="{{ route('tag.index') }}"
                    class="font-bold rounded text-xs bg-green-500 hover:bg-green-500/80 text-white px-4 py-2"
                >
                    Back
                </a>

                <button
                    type="submit"
                    class="font-bold rounded text-xs bg-blue-500 hover:bg-blue-500/80 text-white px-4 py-2"
                >
                    Submit
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
