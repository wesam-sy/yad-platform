<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
               

                <div>
                    <h2 class="font-semibold text-xl leading-tight">
                        ملف مستفيد #{{ $beneficiary->id }}
                    </h2>
                    <div class="text-sm text-gray-500 mt-0.5">
                        لوحة تحكم الأدمن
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
                <a href="{{ route('admin.beneficiaries.index') }}" class="text-sm text-indigo-600 hover:underline">
                    المستفيدون
                </a>
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:underline">
                    عرض الموقع
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- بيانات شخصية + مالية --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">

                    <div>
                        <h3 class="font-semibold mb-3">بيانات شخصية</h3>

                        <div class="space-y-2 text-gray-800">
                            <div><span class="text-gray-500">الاسم:</span> <span class="font-semibold">{{ $beneficiary->user->name ?? '-' }}</span></div>
                            <div><span class="text-gray-500">الجوال:</span> {{ $beneficiary->user->phone ?? '-' }}</div>
                            <div><span class="text-gray-500">الإيميل:</span> {{ $beneficiary->user->email ?? '-' }}</div>
                            <div><span class="text-gray-500">الهوية:</span> {{ $beneficiary->user->national_id ?? '-' }}</div>
                            <div><span class="text-gray-500">العنوان:</span> {{ $beneficiary->user->address ?? '-' }}</div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold mb-3">بيانات الحالة الاجتماعية والمالية</h3>

                        <div class="space-y-2 text-gray-800">
                            <div><span class="text-gray-500">عدد أفراد الأسرة:</span> {{ $beneficiary->family_members_count ?? '-' }}</div>
                            <div>
                                <span class="text-gray-500">الدخل الشهري:</span>
                                {{ $beneficiary->monthly_income ? number_format($beneficiary->monthly_income, 0) : '-' }}
                            </div>
                            <div><span class="text-gray-500">الوضع الوظيفي:</span> {{ $beneficiary->employment_status ?? '-' }}</div>
                            <div><span class="text-gray-500">الأولوية:</span> {{ $beneficiary->priority_score ?? '-' }}</div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- قسم المشاريع والتبرعات --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-2">المشاريع والتبرعات المرتبطة بهذا المستفيد</h3>
                <p class="text-sm text-gray-600">
                    سيتم ربط هذا القسم لاحقاً مع الحالات (Cases) والمشاريع (Projects) والتبرعات (Donations) الخاصة بهذا المستفيد.
                </p>
            </div>

            {{-- زر رجوع --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.beneficiaries.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50">
                    ⬅ الرجوع لكل المستفيدين
                </a>
            </div>

        </div>
    </div>
</x-app-layout>