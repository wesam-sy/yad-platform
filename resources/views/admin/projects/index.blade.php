<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="font-semibold text-xl leading-tight">طلبات المستفيدين</h2>
                    <div class="text-sm text-gray-500 mt-0.5">لوحة تحكم الأدمن</div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 hover:underline">لوحة التحكم</a>
                <a href="{{ route('admin.projects.index') }}" class="text-sm text-indigo-600 hover:underline">المشاريع</a>
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:underline">عرض الموقع</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- فلترة --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <h3 class="font-semibold">كل الطلبات</h3>

                    <form method="GET" action="{{ route('admin.beneficiary_requests.index') }}"
                          class="flex items-center gap-3">
                        <span class="text-sm text-gray-600">تصفية حسب الحالة:</span>

                        <select name="status" onchange="this.form.submit()"
                                class="rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">الكل</option>
                            <option value="pending" @selected(($status ?? null) === 'pending')>بانتظار المراجعة</option>
                            <option value="under_review" @selected(($status ?? null) === 'under_review')>تحت المراجعة</option>
                            <option value="approved" @selected(($status ?? null) === 'approved')>مقبول</option>
                            <option value="rejected" @selected(($status ?? null) === 'rejected')>مرفوض</option>
                        </select>
                    </form>
                </div>
            </div>

            {{-- رسائل --}}
            @if(session('success'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-green-700 font-semibold">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-red-700 font-semibold">{{ session('error') }}</div>
                </div>
            @endif

            {{-- جدول --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(empty($requests) || $requests->count() === 0)
                    <div class="text-gray-600">لا توجد طلبات حالياً.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b bg-gray-50 text-gray-700">
                                    <th class="text-right p-3">#</th>
                                    <th class="text-right p-3">الاسم</th>
                                    <th class="text-right p-3">الجوال</th>
                                    <th class="text-right p-3">نوع الطلب</th>
                                    <th class="text-right p-3">الحالة</th>
                                    <th class="text-right p-3">تاريخ التقديم</th>
                                    <th class="text-right p-3">إجراءات</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach($requests as $req)
                                    @php
                                        $typeLabel = match($req->request_type) {
                                            'project' => 'مشروع صغير',
                                            'money' => 'دعم مالي',
                                            'tools' => 'أدوات / معدات',
                                            'training' => 'دورة تدريبية',
                                            default => 'أخرى',
                                        };

                                        $st = $req->status ?? 'pending';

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
                                    @endphp

                                    <tr>
                                        <td class="p-3">{{ $req->id }}</td>
                                        <td class="p-3 font-semibold text-gray-900">{{ $req->name }}</td>
                                        <td class="p-3">{{ $req->phone }}</td>
                                        <td class="p-3">{{ $typeLabel }}</td>

                                        <td class="p-3">
                                            <span class="inline-flex px-2 py-1 rounded text-xs {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        <td class="p-3">{{ optional($req->created_at)->format('Y-m-d H:i') }}</td>

                                        <td class="p-3">
                                            <div class="flex items-center gap-2 flex-wrap">

                                                <a href="{{ route('admin.beneficiary_requests.show', $req) }}"
                                                   class="text-indigo-600 hover:underline text-xs">
                                                    عرض التفاصيل
                                                </a>

                                                @if(!in_array($st, ['approved','rejected']))

                                                    {{-- تحت المراجعة --}}
                                                    <form action="{{ route('admin.beneficiary_requests.review', $req) }}"
                                                          method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit"
                                                                class="px-3 py-1 rounded text-xs bg-blue-600 text-white hover:bg-blue-700">
                                                            تحت المراجعة
                                                        </button>
                                                    </form>

                                                    {{-- قبول --}}
                                                    <form action="{{ route('admin.beneficiary_requests.approve', $req) }}"
                                                          method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit"
                                                                class="px-3 py-1 rounded text-xs bg-green-600 text-white hover:bg-green-700">
                                                            قبول
                                                        </button>
                                                    </form>

                                                    {{-- رفض --}}
                                                    <form action="{{ route('admin.beneficiary_requests.reject', $req) }}"
                                                          method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit"
                                                                class="px-3 py-1 rounded text-xs bg-red-600 text-white hover:bg-red-700">
                                                            رفض
                                                        </button>
                                                    </form>

                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $requests->appends(['status' => $status ?? null])->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>