@extends('layouts.app')

@section('title', 'Expert Person List')

@section('nav_title', 'Expert Person Management')

@section('content')

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">
            รายการผู้เชี่ยวชาญ
        </h1>

        <a
            href="{{ route('expert_person.create') }}"
            class="inline-flex items-center px-4 py-2 rounded-md bg-green-600 hover:bg-green-700 text-white text-sm font-medium"
        >
            + เพิ่มผู้เชี่ยวชาญใหม่
        </a>
    </div>

    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ID</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ชื่อ</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ชุมชน</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">คำอธิบาย</th>
                    <th class="px-4 py-2 text-center text-sm font-medium text-gray-700 w-48">จัดการ</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($experts as $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2 text-sm text-gray-800">
                            {{ $item->id }}
                        </td>

                        <td class="px-4 py-2 text-sm text-gray-800">
                            {{ $item->fname }} {{ $item->lname }}
                        </td>

                        <td class="px-4 py-2 text-sm text-gray-800">
                            {{ $item->community->name }}
                        </td>

                        <td class="px-4 py-2 text-sm text-gray-800">
                            {{ $item->description }}
                        </td>

                        <td class="px-4 py-2 text-center">
                            <div class="flex items-center justify-center space-x-2">

                                {{-- Detail --}}
                                <a
                                    href="{{ route('expert_person.show', $item->id) }}"
                                    class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-xs font-medium"
                                >
                                    Detail
                                </a>

                                {{-- Edit --}}
                                <a
                                    href="{{ route('expert_person.edit', $item->id) }}"
                                    class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-xs font-medium"
                                >
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form
                                    action="{{ route('expert_person.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('ยืนยันการลบข้อมูลผู้เชี่ยวชาญนี้?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-xs font-medium"
                                    >
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach

                @if ($experts->isEmpty())
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                            ยังไม่มีข้อมูลผู้เชี่ยวชาญในระบบ
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

@endsection