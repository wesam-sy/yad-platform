<x-app-layout>
    <x-slot name="header">
        @php
            $st = $requestModel->status ?? 'pending';

            $statusLabel = match($st) {
                'pending' => 'بانتظار المراجعة',
                'under_review' => 'تحت المراجعة',
                'approved' => 'مقبول',
                'rejected' => 'مرفوض',
                default => $st,
            };

            $statusClass = match($st) {
                'approved' => 'bg-green-100 text-green-700',
                'pending' => 'bg-amber-100 text-amber-700',
                'under_review' => 'bg-blue-100 text-blue-700',
                'rejected' => 'bg-red-100 text-red-700',
                default => 'bg-gray-100 text-gray-700',
            };

            $typeLabel = match($requestModel->request_type) {
                'project' => 'دعم مشروع صغير',
                'money' => 'دعم مالي',
                'tools' => 'أدوات / معدات',
                'training' => 'دورة تدريبية',
                default => 'أخرى',
            };
        @endphp

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="font-semibold text-xl leading-tight">
                        تفاصيل طلب #{{ $requestModel->id }}
                    </h2>
                    <div class="text-sm text-gray-500 mt-0.5">
                        لوحة تحكم الأدمن
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="inline-flex px-3 py-1 rounded text-xs font-semibold {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>

                <a href="{{ route('admin.beneficiary_requests.index') }}"
                   class="text-sm text-indigo-600 hover:underline">
                    الرجوع للطلبات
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
                    <div class="text-xs text-gray-500 mt-2">
                        ملاحظة: إن كان عندك SMS Stub فستشاهد السطر في اللوج: <span class="font-mono">SMS OUTGOING (stub)</span>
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

            {{-- بيانات شخصية + بيانات الحالة --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">

                    <div>
                        <h3 class="font-semibold mb-3">بيانات شخصية</h3>

                        <div class="space-y-2 text-gray-800">
                            <div><span class="text-gray-500">الاسم:</span> <span class="font-semibold">{{ $requestModel->name }}</span></div>
                            <div><span class="text-gray-500">الهاتف:</span> {{ $requestModel->phone }}</div>
                            <div><span class="text-gray-500">الإيميل:</span> {{ $requestModel->email ?? '-' }}</div>
                            <div><span class="text-gray-500">الهوية:</span> {{ $requestModel->national_id ?? '-' }}</div>
                            <div><span class="text-gray-500">المدينة:</span> {{ $requestModel->city ?? '-' }}</div>
                            <div><span class="text-gray-500">العنوان:</span> {{ $requestModel->address ?? '-' }}</div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold mb-3">بيانات الحالة</h3>

                        <div class="space-y-2 text-gray-800">
                            <div><span class="text-gray-500">نوع الطلب:</span> {{ $typeLabel }}</div>
                            <div><span class="text-gray-500">عدد أفراد الأسرة:</span> {{ $requestModel->family_members_count ?? '-' }}</div>
                            <div>
                                <span class="text-gray-500">الدخل الشهري:</span>
                                {{ $requestModel->monthly_income ? number_format($requestModel->monthly_income, 0) : '-' }}
                            </div>
                            <div><span class="text-gray-500">الوضع الوظيفي:</span> {{ $requestModel->employment_status ?? '-' }}</div>
                            <div><span class="text-gray-500">تاريخ التقديم:</span> {{ optional($requestModel->created_at)->format('Y-m-d H:i') }}</div>

                            <div class="pt-2 border-t border-gray-100 mt-2">
                                <div>
                                    <span class="text-gray-500">تم التعامل بواسطة:</span>
                                    {{ $requestModel->handler?->name ?? '-' }}
                                </div>
                                <div>
                                    <span class="text-gray-500">تاريخ التعامل:</span>
                                    {{ optional($requestModel->handled_at)->format('Y-m-d H:i') ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- وصف الحالة --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">وصف الحالة</h3>

                @if(!empty($requestModel->description))
                    <div class="text-gray-800 whitespace-pre-wrap leading-relaxed">
                        {{ $requestModel->description }}
                    </div>
                @else
                    <div class="text-gray-600">لا يوجد وصف.</div>
                @endif
            </div>

            {{-- ملاحظات الأدمن + أزرار الإجراءات --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">إجراء الإدارة</h3>

                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            ملاحظات الأدمن (اختياري)
                        </label>

                        <textarea
                            id="admin_notes_textarea"
                            name="admin_notes"
                            rows="4"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >{{ old('admin_notes', $requestModel->admin_notes) }}</textarea>

                        <div class="text-xs text-gray-500 mt-2">
                            سيتم إرسال هذه الملاحظات للمستفيد داخل الرسالة (Email/SMS) إذا أضفتها في Notification.
                        </div>
                    </div>

                    @if(!in_array($requestModel->status, ['approved', 'rejected']))
                        <div class="flex flex-wrap gap-3">

                            {{-- ✅ تحويل إلى تحت المراجعة --}}
                            @if(($requestModel->status ?? 'pending') !== 'under_review')
                                <form method="POST" action="{{ route('admin.beneficiary_requests.review', $requestModel) }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                                    >
                                        🕵️‍♂️ تحويل إلى "تحت المراجعة"
                                    </button>
                                </form>
                            @else
                                <span class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-md border border-blue-100 text-sm">
                                    الحالة حالياً: تحت المراجعة ✅
                                </span>
                            @endif

                            {{-- ✅ موافقة --}}
                            <form method="POST" action="{{ route('admin.beneficiary_requests.approve', $requestModel) }}">
                                @csrf
                                <input type="hidden" name="admin_notes" id="approve_notes">

                                <button
                                    type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700"
                                    onclick="document.getElementById('approve_notes').value = document.getElementById('admin_notes_textarea').value;"
                                >
                                    ✅ موافقة وتحويل لمستفيد
                                </button>
                            </form>

                            {{-- ❌ رفض --}}
                            <form method="POST" action="{{ route('admin.beneficiary_requests.reject', $requestModel) }}">
                                @csrf
                                <input type="hidden" name="admin_notes" id="reject_notes">

                                <button
                                    type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50"
                                    onclick="document.getElementById('reject_notes').value = document.getElementById('admin_notes_textarea').value;"
                                >
                                    ❌ رفض الطلب
                                </button>
                            </form>

                        </div>

                        <div class="text-xs text-gray-500 pt-3 border-t border-gray-100">
                            بعد الضغط على موافقة/رفض: راقب اللوج عبر:
                            <span class="font-mono">tail -f storage/logs/laravel.log</span>
                        </div>
                    @else
                        <div class="text-sm text-gray-600">
                            تم التعامل مع هذا الطلب ولا يمكن تغييره الآن.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>