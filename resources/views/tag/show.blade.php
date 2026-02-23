@extends('layouts.app')

@section('title', 'Tag Detail')
@section('nav_title', 'Tag Management')

@section('content')
    <div class="w-2/3 mx-auto my-10">

        {{-- หัวข้อ + ปุ่ม Back --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Tag Detail
            </h2>

            <a
                href="{{ route('tag.index') }}"
                class="font-bold rounded text-xs bg-gray-500 hover:bg-gray-600 text-white px-4 py-2"
            >
                Back
            </a>
        </div>

        {{-- กล่องรายละเอียด --}}
        <div class="bg-white shadow-md rounded px-8 py-6">
            <dl class="divide-y divide-gray-200">

                <div class="py-3 flex items-center">
                    <dt class="w-1/4 text-sm font-medium text-gray-500">
                        ID
                    </dt>
                    <dd class="text-sm text-gray-900">
                        {{ $tag->id }}
                    </dd>
                </div>

                <div class="py-3 flex items-center">
                    <dt class="w-1/4 text-sm font-medium text-gray-500">
                        Description
                    </dt>
                    <dd class="text-sm text-gray-900">
                        {{ $tag->tag_name }}
                    </dd>
                </div>

            </dl>
        </div>

    </div>
@endsection
