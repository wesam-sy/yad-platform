<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
            

                <div>
                    <h2 class="font-semibold text-xl leading-tight">
                        لوحة تحكم الأدمن
                    </h2>
                    <div class="text-sm text-gray-500 mt-0.5">
                        إدارة المستفيدين
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 hover:underline">
                    لوحة التحكم
                </a>
                <a href="{{ route('admin.beneficiary_requests.index') }}" class="text-sm text-indigo-600 hover:underline">
                    طلبات المستفيدين
                </a>
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:underline">
                    عرض الموقع
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- عنوان + سطر وصف --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold">قائمة المستفيدين</h3>

                    <span class="text-sm text-gray-500">
                        العدد: {{ method_exists($beneficiaries, 'total') ? $beneficiaries->total() : $beneficiaries->count() }}
                    </span>
                </div>
            </div>

            {{-- جدول --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(empty($beneficiaries) || $beneficiaries->count() === 0)
                    <div class="text-gray-600">
                        لا توجد مستفيدين حتى الآن.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b bg-gray-50 text-gray-700">
                                    <th class="text-right p-3">#</th>
                                    <th class="text-right p-3">الاسم</th>
                                    <th class="text-right p-3">الجوال</th>
                                    <th class="text-right p-3">المدينة</th>
                                    <th class="text-right p-3">عدد أفراد الأسرة</th>
                                    <th class="text-right p-3">الدخل الشهري</th>
                                    <th class="text-right p-3">إجراءات</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach($beneficiaries as $b)
                                    <tr>
                                        <td class="p-3">{{ $b->id }}</td>
                                        <td class="p-3 font-semibold text-gray-900">{{ $b->user->name ?? '-' }}</td>
                                        <td class="p-3">{{ $b->user->phone ?? '-' }}</td>
                                        <td class="p-3">{{ $b->user->address ?? '-' }}</td>
                                        <td class="p-3">{{ $b->family_members_count ?? '-' }}</td>
                                        <td class="p-3">
                                            {{ $b->monthly_income ? number_format($b->monthly_income, 0) : '-' }}
                                        </td>
                                        <td class="p-3">
                                            <a href="{{ route('admin.beneficiaries.show', $b) }}"
                                               class="text-indigo-600 hover:underline text-xs">
                                                عرض الملف
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($beneficiaries, 'links'))
                        <div class="mt-4">
                            {{ $beneficiaries->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</x-app-layout>