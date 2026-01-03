<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              
                <h2 class="font-semibold text-xl leading-tight">
                    تقارير الشريك
                </h2>
            </div>

            <a href="{{ route('partners.reports.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                + إضافة تقرير
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- شريط أدوات: فلترة + روابط سريعة --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <form method="GET" action="{{ route('partners.reports.index') }}" class="flex items-center gap-3">
                        <span class="text-sm text-gray-600">تصفية حسب الحالة:</span>

                        <select name="status"
                                onchange="this.form.submit()"
                                class="rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">الكل</option>
                            <option value="pending"  @selected(($status ?? null) === 'pending')>بانتظار المراجعة</option>
                            <option value="approved" @selected(($status ?? null) === 'approved')>مقبول</option>
                            <option value="rejected" @selected(($status ?? null) === 'rejected')>مرفوض</option>
                        </select>
                    </form>

                    <div class="flex items-center gap-4">
                        <a href="{{ route('partners.dashboard') }}" class="text-sm text-indigo-600 hover:underline">
                            لوحة الشريك
                        </a>
                        <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:underline">
                            عرض الموقع
                        </a>
                    </div>
                </div>
            </div>

            {{-- رسالة نجاح --}}
            @if(session('success'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-green-700 font-semibold">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{-- جدول التقارير --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold">كل التقارير</h3>
                </div>

                @if(empty($reports) || $reports->count() === 0)
                    <div class="text-gray-600">
                        لا توجد تقارير بعد.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b bg-gray-50 text-gray-700">
                                    <th class="text-right p-3">العنوان</th>
                                    <th class="text-right p-3">المشروع</th>
                                    <th class="text-right p-3">الحالة</th>
                                    <th class="text-right p-3">تاريخ الإرسال</th>
                                    <th class="text-right p-3">تفاصيل</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach($reports as $report)
                                    @php
                                        $status = $report->status ?? 'pending';

                                        $statusLabel = match($status) {
                                            'pending' => 'بانتظار المراجعة',
                                            'approved' => 'مقبول',
                                            'rejected' => 'مرفوض',
                                            default => $status,
                                        };

                                        $statusClass = match($status) {
                                            'approved' => 'bg-green-100 text-green-700',
                                            'pending' => 'bg-amber-100 text-amber-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                            default => 'bg-gray-100 text-gray-700',
                                        };
                                    @endphp

                                    <tr>
                                        <td class="p-3 font-semibold text-gray-900">
                                            {{ $report->title }}
                                        </td>

                                        <td class="p-3">
                                            {{ $report->project?->name ?? '—' }}
                                        </td>

                                        <td class="p-3">
                                            <span class="inline-flex px-2 py-1 rounded text-xs {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        <td class="p-3">
                                            {{ optional($report->created_at)->format('Y-m-d') }}
                                        </td>

                                        <td class="p-3">
                                            <a href="{{ route('partners.reports.show', $report) }}"
                                               class="text-indigo-600 hover:underline text-xs">
                                                👁 عرض التفاصيل
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($reports, 'links'))
                        <div class="mt-4">
                            {{ $reports->appends(['status' => $status ?? null])->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</x-app-layout>