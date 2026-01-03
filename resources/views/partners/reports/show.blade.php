<x-app-layout>
    <x-slot name="header">
        @php
            $status = $report->status ?? 'pending';

            $statusLabel = match($status) {
                'approved' => 'مقبول من الإدارة',
                'rejected' => 'مرفوض من الإدارة',
                default => 'بانتظار المراجعة',
            };

            $statusClass = match($status) {
                'approved' => 'bg-green-100 text-green-700',
                'rejected' => 'bg-red-100 text-red-700',
                default => 'bg-amber-100 text-amber-700',
            };
        @endphp

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img
                    src="{{ asset('assets/images/logo.png') }}"
                    alt="شعار يد تعطي ويد تبني"
                    class="h-9 w-auto"
                >
                <div>
                    <h2 class="font-semibold text-xl leading-tight">
                        تفاصيل التقرير
                    </h2>
                    <div class="text-sm text-gray-500 mt-0.5">
                        {{ optional($report->created_at)->format('Y-m-d H:i') }}
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="inline-flex px-3 py-1 rounded text-xs font-semibold {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>

                <a href="{{ route('partners.reports.index') }}"
                   class="text-sm text-indigo-600 hover:underline">
                    الرجوع للتقارير
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- عنوان التقرير --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="text-sm text-gray-500 mb-1">عنوان التقرير</div>
                <div class="text-lg font-semibold text-gray-900">
                    {{ $report->title }}
                </div>
            </div>

            {{-- المشروع المرتبط --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="text-sm text-gray-500 mb-2">المشروع المرتبط</div>

                @if($report->project)
                    <div class="font-semibold text-gray-900">
                        {{ $report->project->name }}
                    </div>
                @else
                    <div class="text-gray-600">
                        لا يوجد مشروع محدد لهذا التقرير.
                    </div>
                @endif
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
                        لم تقم بإضافة ملخّص لهذا التقرير.
                    </div>
                @endif
            </div>

            {{-- ملاحظات الإدارة --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">ملاحظات الإدارة</h3>

                @if(!empty($report->admin_notes))
                    <div class="text-gray-800 whitespace-pre-wrap leading-relaxed">
                        {{ $report->admin_notes }}
                    </div>
                @else
                    <div class="text-gray-600">
                        لا توجد ملاحظات من الإدارة حتى الآن.
                    </div>
                @endif
            </div>

            {{-- أزرار أسفل الصفحة --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('partners.reports.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50">
                    ⬅ الرجوع لقائمة التقارير
                </a>

                <a href="{{ route('partners.reports.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    + إضافة تقرير
                </a>
            </div>

        </div>
    </div>
</x-app-layout>