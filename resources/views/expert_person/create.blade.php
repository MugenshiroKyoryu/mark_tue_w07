@extends('layouts.app')

@section('title', 'Add Expert Person')
@section('nav_title', 'Expert Person Management')

@section('content')
    <div class="w-2/3 mx-auto my-10">

        {{-- หัวข้อหน้า --}}
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Add Expert Person
        </h2>

        {{-- แสดงข้อความสำเร็จ --}}
        @if ($message = session('success'))
            <div
                class="mb-6 bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md"
                role="alert"
            >
                <div class="flex">
                    <div class="py-1">
                        <svg
                            class="fill-current h-6 w-6 text-teal-500 mr-4"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20"
                        >
                            <path
                                d="M2.93 17.07A10 10 0 1 1 17.07 2.93
                                10 10 0 0 1 2.93 17.07zm12.73-1.41
                                A8 8 0 1 0 4.34 4.34a8 8 0 0 0
                                11.32 11.32zM9 11V9h2v6H9v-4
                                zm0-6h2v2H9V5z"
                            />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold">{{ $message }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- กล่องฟอร์ม --}}
        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8">
            <form action="{{ route('expert_person.store') }}" method="POST">
                @csrf

                {{-- Firstname --}}
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Firstname
                    </label>

                    <input
                        type="text"
                        name="fname"
                        value="{{ old('fname') }}"
                        placeholder="Firstname"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                               focus:outline-none focus:shadow-outline @error('fname') border-red-500 @enderror"
                    >

                    @error('fname')
                        <p class="text-red-500 text-xs italic mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Lastname --}}
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Lastname
                    </label>

                    <input
                        type="text"
                        name="lname"
                        value="{{ old('lname') }}"
                        placeholder="Lastname"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                               focus:outline-none focus:shadow-outline @error('lname') border-red-500 @enderror"
                    >

                    @error('lname')
                        <p class="text-red-500 text-xs italic mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Description
                    </label>

                    <textarea
                        name="description"
                        rows="3"
                        placeholder="รายละเอียดความเชี่ยวชาญ"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                               focus:outline-none focus:shadow-outline
                               min-h-[120px] resize-y
                               @error('description') border-red-500 @enderror"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="text-red-500 text-xs italic mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Community --}}
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Community
                    </label>

                    <div class="relative">
                        <select
                            name="community_id"
                            class="shadow appearance-none border rounded w-full py-2 pl-3 pr-10 text-gray-700 leading-tight
                                   focus:outline-none focus:shadow-outline
                                   @error('community_id') border-red-500 @enderror"
                        >
                            @foreach ($communities as $item)
                                <option value="{{ $item->id }}"
                                    @if (old('community_id') == $item->id)
                                        selected
                                    @endif
                                >
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>

                        {{-- ลูกศร dropdown --}}
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    @error('community_id')
                        <p class="text-red-500 text-xs italic mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- ปุ่ม Back / Submit --}}
                <div class="flex items-center justify-between mt-6">
                    <a
                        href="{{ route('expert_person.index') }}"
                        class="font-bold rounded text-xs bg-gray-500 hover:bg-gray-600 text-white px-4 py-2"
                    >
                        Back
                    </a>

                    <button
                        type="submit"
                        class="font-bold rounded text-xs bg-blue-500 hover:bg-blue-600 text-white px-4 py-2"
                    >
                        Submit
                    </button>
                </div>

            </form>
        </div>

    </div>
@endsection
