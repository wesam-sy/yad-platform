<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
             <div>
                    <h2 class="font-semibold text-xl leading-tight">
                        تقارير شركاء العمل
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
                <a href="{{ route('admin.partners.index') }}" class="text-sm text-indigo-600 hover:underline">
                    شركاء العمل
                </a>
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:underline">
                    عرض الموقع
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- شريط الفلترة --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <h3 class="font-semibold">كل التقارير</h3>

                    <form method="GET"
                          action="{{ route('admin.partner_reports.index') }}"
                          class="flex items-center gap-3">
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
                @if(empty($reports) || $reports->count() === 0)
                    <div class="text-gray-600">
                        لا توجد تقارير حتى الآن.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b bg-gray-50 text-gray-700">
                                    <th class="text-right p-3">#</th>
                                    <th class="text-right p-3">العنوان</th>
                                    <th class="text-right p-3">الشريك</th>
                                    <th class="text-right p-3">المشروع</th>
                                    <th class="text-right p-3">الحالة</th>
                                    <th class="text-right p-3">تاريخ الإرسال</th>
                                    <th class="text-right p-3">إجراءات</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach($reports as $report)
                                    @php
                                        $st = $report->status ?? 'pending';

                                        $statusLabel = match($st) {
                                            'pending' => 'بانتظار المراجعة',
                                            'approved' => 'مقبول',
                                            'rejected' => 'مرفوض',
                                            default => $st,
                                        };

                                        $statusClass = match($st) {
                                            'approved' => 'bg-green-100 text-green-700',
                                            'pending' => 'bg-amber-100 text-amber-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                            default => 'bg-gray-100 text-gray-700',
                                        };
                                    @endphp

                                    <tr>
                                        <td class="p-3">{{ $report->id }}</td>
                                        <td class="p-3 font-semibold text-gray-900">{{ $report->title }}</td>
                                        <td class="p-3">{{ $report->partner?->name ?? '—' }}</td>
                                        <td class="p-3">{{ $report->project?->name ?? '—' }}</td>

                                        <td class="p-3">
                                            <span class="inline-flex px-2 py-1 rounded text-xs {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        <td class="p-3">{{ optional($report->created_at)->format('Y-m-d') }}</td>

                                        <td class="p-3">
                                            <a href="{{ route('admin.partner_reports.show', $report) }}"
                                               class="text-indigo-600 hover:underline text-xs">
                                                عرض التفاصيل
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