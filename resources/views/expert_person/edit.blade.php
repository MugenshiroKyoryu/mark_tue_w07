@extends('layouts.app')

@section('title', 'Edit Expert Person')

@section('content')
<div class="w-2/3 mx-auto my-10">

    <h2 class="text-2xl font-bold text-center mb-6">
        Edit Expert Person
    </h2>

    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8">

        <form action="{{ route('expert_person.update', $expert_person->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Firstname --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Firstname
                </label>

                <input
                    type="text"
                    name="fname"
                    value="{{ old('fname', $expert_person->fname) }}"
                    placeholder="Firstname"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('fname') border-red-500 @enderror"
                >

                @error('fname')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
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
                    value="{{ old('lname', $expert_person->lname) }}"
                    placeholder="Lastname"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('lname') border-red-500 @enderror"
                >

                @error('lname')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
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
                           focus:outline-none focus:shadow-outline @error('description') border-red-500 @enderror"
                >{{ old('description', $expert_person->description) }}</textarea>

                @error('description')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Community --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Community
                </label>

                <select
                    name="community_id"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('community_id') border-red-500 @enderror"
                >
                    @foreach ($communities as $item)
                        <option value="{{ $item->id }}"
                            @if ($item->id == old('community_id', $expert_person->community_id))
                                selected
                            @endif
                        >
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>

                @error('community_id')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- ปุ่ม Back / Submit --}}
            <div class="flex items-center justify-between mt-6">

                <a
                    href="{{ route('expert_person.index') }}"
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
