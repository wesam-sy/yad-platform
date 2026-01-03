<x-app-layout>
    <x-slot name="header">
        @php
            $st = $report->status ?? 'pending';

            $statusLabel = match($st) {
                'approved' => 'مقبول',
                'rejected' => 'مرفوض',
                default => 'بانتظار المراجعة',
            };

            $statusClass = match($st) {
                'approved' => 'bg-green-100 text-green-700',
                'rejected' => 'bg-red-100 text-red-700',
                default => 'bg-amber-100 text-amber-700',
            };
        @endphp

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              
                <div>
                    <h2 class="font-semibold text-xl leading-tight">
                        تفاصيل تقرير شريك #{{ $report->id }}
                    </h2>
                    <div class="text-sm text-gray-500 mt-0.5">
                        {{ $report->title }}
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="inline-flex px-3 py-1 rounded text-xs font-semibold {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>

                <a href="{{ route('admin.partner_reports.index') }}"
                   class="text-sm text-indigo-600 hover:underline">
                    الرجوع للتقارير
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- رسائل النجاح/الخطأ --}}
            @if(session('success'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-green-700 font-semibold">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-red-700 font-semibold">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            {{-- بطاقة حالة أعلى الصفحة --}}
            @php
                $bannerClass = match($st) {
                    'approved' => 'bg-green-50 text-green-800',
                    'rejected' => 'bg-red-50 text-red-800',
                    default => 'bg-blue-50 text-blue-800',
                };

                $bannerText = match($st) {
                    'approved' => '✅ هذا التقرير مقبول ويمكن استخدامه في تقارير المتبرعين.',
                    'rejected' => '❌ هذا التقرير مرفوض، يمكنك إضافة ملاحظة واضحة للشريك.',
                    default => '⏳ هذا التقرير قيد المراجعة، افحص البيانات ثم اتخذ القرار المناسب.',
                };
            @endphp

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="rounded-lg p-4 text-sm {{ $bannerClass }}">
                    {{ $bannerText }}
                </div>
            </div>

            {{-- بيانات الشريك + المشروع والتواريخ --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">

                    {{-- بيانات الشريك --}}
                    <div class="rounded-lg border p-4">
                        <h3 class="font-semibold mb-3">بيانات الشريك</h3>

                        <div class="space-y-2 text-gray-800">
                            <div><span class="text-gray-500">الشريك:</span> <span class="font-semibold">{{ $report->partner?->name ?? '—' }}</span></div>
                            <div><span class="text-gray-500">مسؤول التواصل:</span> {{ $report->partner?->contact_person ?? '—' }}</div>
                            <div><span class="text-gray-500">هاتف:</span> {{ $report->partner?->phone ?? '—' }}</div>
                            <div><span class="text-gray-500">واتساب:</span> {{ $report->partner?->whatsapp ?? '—' }}</div>
                            <div><span class="text-gray-500">البريد:</span> {{ $report->partner?->email ?? '—' }}</div>

                            @if($report->partner?->website)
                                <div>
                                    <span class="text-gray-500">الموقع:</span>
                                    <a class="text-indigo-600 hover:underline" href="{{ $report->partner->website }}" target="_blank" rel="noopener">
                                        {{ $report->partner->website }}
                                    </a>
                                </div>
                            @endif

                            @if($report->partner?->address)
                                <div><span class="text-gray-500">العنوان:</span> {{ $report->partner->address }}</div>
                            @endif

                            @if($report->partner?->description)
                                <div class="pt-2">
                                    <div class="text-gray-500 mb-1">وصف الشريك:</div>
                                    <div class="text-gray-800 whitespace-pre-wrap leading-relaxed">
                                        {{ $report->partner->description }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- بيانات المشروع + التواريخ --}}
                    <div class="rounded-lg border p-4">
                        <h3 class="font-semibold mb-3">المشروع والتواريخ</h3>

                        <div class="space-y-2 text-gray-800">
                            <div><span class="text-gray-500">المشروع:</span> <span class="font-semibold">{{ $report->project?->name ?? '—' }}</span></div>
                            <div><span class="text-gray-500">تاريخ إرسال التقرير:</span> {{ optional($report->created_at)->format('Y-m-d H:i') }}</div>

                            @if($report->reviewer)
                                <div><span class="text-gray-500">تمت المراجعة بواسطة:</span> {{ $report->reviewer->name }}</div>
                                <div>
                                    <span class="text-gray-500">تاريخ المراجعة:</span>
                                    {{ $report->reviewed_at ? \Carbon\Carbon::parse($report->reviewed_at)->format('Y-m-d H:i') : '—' }}
                                </div>
                            @endif

                            @if($report->admin_notes)
                                <div class="pt-2">
                                    <div class="text-gray-500 mb-1">ملاحظات الإدارة السابقة:</div>
                                    <div class="text-gray-800 whitespace-pre-wrap leading-relaxed">
                                        {{ $report->admin_notes }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            {{-- ملخص التقرير --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">ملخّص التقرير</h3>

                @if(!empty($report->summary))
                    <div class="text-gray-800 whitespace-pre-wrap leading-relaxed">
                        {{ $report->summary }}
                    </div>
                @else
                    <div class="text-gray-600">
                        لا يوجد ملخص مضاف.
                    </div>
                @endif
            </div>

            {{-- قرار الإدارة --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-2">قرار الإدارة</h3>
                <p class="text-sm text-gray-600 mb-4">
                    اكتب ملاحظتك حول هذا التقرير (سبب القبول أو الرفض)، ثم اختر الإجراء المناسب.
                </p>

                <form method="POST" class="space-y-3">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            ملاحظات الأدمن (إلزامي)
                        </label>

                        <textarea
                            name="admin_notes"
                            rows="4"
                            required
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="مثال: تمت مراجعة الفواتير والتقرير مطابق للمشروع…"
                        >{{ old('admin_notes', $report->admin_notes) }}</textarea>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button
                            type="submit"
                            formaction="{{ route('admin.partner_reports.approve', $report) }}"
                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700"
                        >
                            ✅ الموافقة على التقرير
                        </button>

                        <button
                            type="submit"
                            formaction="{{ route('admin.partner_reports.reject', $report) }}"
                            class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50"
                        >
                            ❌ رفض التقرير
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>