<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">

    

        <a href="{{ route('partners.reports.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
            ➕ تقرير جديد
        </a>

    </div>
</x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- بطاقة الترحيب + بيانات الشريك --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="mb-4">
                    مرحباً يا <strong>{{ $partner->name ?? 'شريك عمل' }}</strong>
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-lg border">
                        <div class="text-sm text-gray-500 mb-1">لوحة التحكم</div>
                        <div class="font-semibold">شريك العمل</div>
                    </div>

                    <div class="p-4 rounded-lg border">
                        <div class="text-sm text-gray-500 mb-1">عدد التقارير</div>
                        <div class="font-semibold">{{ $reportsCount ?? 0 }}</div>
                    </div>
                </div>
            </div>

            {{-- ملخص سريع --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">ملخص تقاريرك</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 rounded-lg border">
                        <div class="text-sm text-gray-500 mb-1">إجمالي التقارير</div>
                        <div class="text-2xl font-bold">{{ $reportsCount ?? 0 }}</div>
                        <div class="text-xs text-gray-500 mt-1">كل التقارير</div>
                    </div>

                    <div class="p-4 rounded-lg border">
                        <div class="text-sm text-gray-500 mb-1">بانتظار المراجعة</div>
                        <div class="text-2xl font-bold text-amber-600">{{ $pendingCount ?? 0 }}</div>
                        <div class="text-xs text-gray-500 mt-1">قيد المراجعة</div>
                    </div>

                    <div class="p-4 rounded-lg border">
                        <div class="text-sm text-gray-500 mb-1">تقارير مقبولة</div>
                        <div class="text-2xl font-bold text-green-600">{{ $approvedCount ?? 0 }}</div>
                        <div class="text-xs text-gray-500 mt-1">تمت الموافقة</div>
                    </div>
                </div>
            </div>

            {{-- جدول آخر التقارير --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold">آخر تقاريرك</h3>

                    <a href="{{ route('partners.reports.index') }}"
                       class="text-indigo-600 hover:underline text-sm">
                        استعراض كل التقارير
                    </a>
                </div>

                @php
                    // اختياري: لو عندك $reports من الكنترولر
                    $reports = $reports ?? collect();
                @endphp

                @if(empty($reports) || $reports->count() === 0)
                    <div class="text-gray-600">
                        لا يوجد لديك تقارير بعد. ابدأ الآن بإضافة تقرير جديد.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b bg-gray-50 text-gray-700">
                                    <th class="text-right p-3">#</th>
                                    <th class="text-right p-3">العنوان</th>
                                    <th class="text-right p-3">الحالة</th>
                                    <th class="text-right p-3">التاريخ</th>
                                    <th class="text-right p-3">إجراء</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach($reports as $r)
                                    @php
                                        $status = $r->status ?? 'pending';

                                        $statusLabel = match($status) {
                                            'approved' => 'مقبول',
                                            'pending', 'pending_review' => 'بانتظار المراجعة',
                                            'rejected' => 'مرفوض',
                                            default => $status,
                                        };

                                        $statusClass = match($status) {
                                            'approved' => 'bg-green-100 text-green-700',
                                            'pending', 'pending_review' => 'bg-amber-100 text-amber-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                            default => 'bg-gray-100 text-gray-700',
                                        };
                                    @endphp

                                    <tr>
                                        <td class="p-3">{{ $r->id }}</td>

                                        <td class="p-3">
                                            <div class="font-semibold text-gray-900">
                                                {{ $r->title ?? ('تقرير #' . $r->id) }}
                                            </div>
                                            @if(!empty($r->summary))
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ \Illuminate\Support\Str::limit($r->summary, 60) }}
                                                </div>
                                            @endif
                                        </td>

                                        <td class="p-3">
                                            <span class="inline-flex px-2 py-1 rounded text-xs {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        <td class="p-3">
                                            {{ optional($r->created_at)->format('Y-m-d H:i') }}
                                        </td>

                                        <td class="p-3">
                                            {{-- عدلها حسب routes عندك --}}
                                            <a href="{{ route('partners.reports.show', $r->id) ?? '#' }}"
                                               class="text-indigo-600 hover:underline text-xs">
                                                عرض
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- إذا $reports paginator --}}
                    @if(method_exists($reports, 'links'))
                        <div class="mt-4">
                            {{ $reports->links() }}
                        </div>
                    @endif
                @endif
            </div>

            {{-- قسم لاحقاً --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-2">ماذا ستجد هنا لاحقاً؟</h3>
                <ul class="list-disc ms-5 space-y-1 text-gray-700">
                    <li>تفاصيل أكثر عن كل تقرير</li>
                    <li>مرفقات وصور للتقارير</li>
                    <li>تحميل PDF للتقارير</li>
                    <li>إشعارات بحالة المراجعة</li>
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>