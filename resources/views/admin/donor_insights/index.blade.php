{{-- resources/views/admin/donor_insights/index.blade.php --}}

<x-app-layout>
    @php
        $status = $status ?? request('status');
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <div>
                <h2 class="font-semibold text-xl leading-tight">
                    اقتراحات وتقييمات المتبرعين
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    متابعة اقتراحات المتبرعين + تقييماتهم + مراجعات المشاريع.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50">
                    رجوع للوحة الأدمن
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Alerts --}}
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded">
                    <ul class="list-disc ms-5 space-y-1">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <div class="text-sm text-gray-500">كل الاقتراحات</div>
                    <div class="text-2xl font-bold mt-1">{{ $stats['suggestions_total'] ?? 0 }}</div>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <div class="text-sm text-gray-500">اقتراحات جديدة</div>
                    <div class="text-2xl font-bold mt-1 text-amber-600">{{ $stats['suggestions_new'] ?? 0 }}</div>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <div class="text-sm text-gray-500">Feedback</div>
                    <div class="text-2xl font-bold mt-1 text-indigo-700">{{ $stats['feedback_total'] ?? 0 }}</div>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <div class="text-sm text-gray-500">مراجعات المشاريع</div>
                    <div class="text-2xl font-bold mt-1 text-green-700">{{ $stats['reviews_total'] ?? 0 }}</div>
                </div>
            </div>

            {{-- Filter --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <h3 class="font-semibold">فلترة الاقتراحات</h3>

                    <form method="GET" class="flex items-center gap-2">
                        <label class="text-sm text-gray-600">الحالة:</label>
                        <select name="status" class="border rounded px-3 py-2 text-sm">
                            <option value="">الكل</option>
                            <option value="new" @selected($status === 'new')>جديد</option>
                            <option value="reviewing" @selected($status === 'reviewing')>قيد المراجعة</option>
                            <option value="done" @selected($status === 'done')>تم</option>
                        </select>

                        <button class="px-4 py-2 rounded bg-gray-900 text-white text-sm hover:bg-gray-800">
                            تطبيق
                        </button>

                        <a href="{{ route('admin.donor_insights.index') }}"
                           class="px-4 py-2 rounded border text-sm hover:bg-gray-50">
                            تصفير
                        </a>
                    </form>
                </div>
            </div>

            {{-- Suggestions --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold">اقتراحات المتبرعين</h3>
                    <div class="text-xs text-gray-500">
                        الصفحة: {{ method_exists($suggestions, 'currentPage') ? $suggestions->currentPage() : 1 }}
                    </div>
                </div>

                @if($suggestions->count() === 0)
                    <div class="text-gray-600 text-sm">لا توجد اقتراحات حالياً.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b text-gray-700">
                                    <th class="text-right p-3">#</th>
                                    <th class="text-right p-3">المتبرع</th>
                                    <th class="text-right p-3">العنوان</th>
                                    <th class="text-right p-3">الحالة</th>
                                    <th class="text-right p-3">التاريخ</th>
                                    <th class="text-right p-3">التفاصيل</th>
                                    <th class="text-right p-3">إجراء</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach($suggestions as $s)
                                    @php
                                        $badge = match($s->status) {
                                            'new' => 'bg-amber-100 text-amber-800',
                                            'reviewing' => 'bg-indigo-100 text-indigo-800',
                                            'done' => 'bg-green-100 text-green-800',
                                            default => 'bg-gray-100 text-gray-700'
                                        };

                                        $statusLabel = match($s->status) {
                                            'new' => 'جديد',
                                            'reviewing' => 'قيد المراجعة',
                                            'done' => 'تم',
                                            default => $s->status
                                        };

                                        $donorName = $s->donor?->user?->name ?? 'غير معروف';
                                        $donorEmail = $s->donor?->user?->email ?? null;
                                    @endphp

                                    <tr>
                                        <td class="p-3">{{ $s->id }}</td>
                                        <td class="p-3">
                                            <div class="font-medium text-gray-900">{{ $donorName }}</div>
                                            @if($donorEmail)
                                                <div class="text-xs text-gray-500">{{ $donorEmail }}</div>
                                            @endif
                                        </td>

                                        <td class="p-3">
                                            <div class="font-medium">{{ $s->subject ?? 'بدون عنوان' }}</div>
                                        </td>

                                        <td class="p-3">
                                            <span class="inline-flex px-2 py-1 rounded text-xs {{ $badge }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        <td class="p-3 text-gray-600">
                                            {{ optional($s->created_at)->format('Y-m-d H:i') }}
                                        </td>

                                        <td class="p-3">
                                            <details class="cursor-pointer">
                                                <summary class="text-indigo-600 hover:underline text-xs">عرض</summary>
                                                <div class="mt-2 text-gray-700 whitespace-pre-wrap border rounded p-3 bg-gray-50">
                                                    {{ $s->message }}
                                                </div>
                                            </details>
                                        </td>

                                        <td class="p-3">
                                            @if(Route::has('admin.donor_suggestions.status'))
                                                <form method="POST" action="{{ route('admin.donor_suggestions.status', $s->id) }}" class="flex items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="border rounded px-2 py-1 text-xs">
                                                        <option value="new" @selected($s->status==='new')>جديد</option>
                                                        <option value="reviewing" @selected($s->status==='reviewing')>قيد المراجعة</option>
                                                        <option value="done" @selected($s->status==='done')>تم</option>
                                                    </select>
                                                    <button class="px-3 py-1 rounded bg-gray-900 text-white text-xs hover:bg-gray-800">
                                                        حفظ
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400">عرّف Route التحديث أولاً</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $suggestions->links() }}
                    </div>
                @endif
            </div>

            {{-- Feedback --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold">تقييمات/ملاحظات المتبرعين (Feedback)</h3>
                    <div class="text-xs text-gray-500">
                        الصفحة: {{ method_exists($feedback, 'currentPage') ? $feedback->currentPage() : 1 }}
                    </div>
                </div>

                @if($feedback->count() === 0)
                    <div class="text-gray-600 text-sm">لا يوجد Feedback حالياً.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b text-gray-700">
                                    <th class="text-right p-3">#</th>
                                    <th class="text-right p-3">المستخدم</th>
                                    <th class="text-right p-3">التقييم</th>
                                    <th class="text-right p-3">مرتبط بـ</th>
                                    <th class="text-right p-3">الرسالة</th>
                                    <th class="text-right p-3">التاريخ</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach($feedback as $f)
                                    @php
                                        $uname = $f->user?->name ?? 'غير معروف';
                                        $uemail = $f->user?->email ?? null;
                                        $rating = (int) ($f->rating ?? 0);
                                        $projectName = $f->project?->name ?? null;
                                    @endphp

                                    <tr>
                                        <td class="p-3">{{ $f->id }}</td>
                                        <td class="p-3">
                                            <div class="font-medium">{{ $uname }}</div>
                                            @if($uemail)
                                                <div class="text-xs text-gray-500">{{ $uemail }}</div>
                                            @endif
                                        </td>
                                        <td class="p-3">
                                            @if($rating)
                                                <span class="text-amber-600">
                                                    {{ str_repeat('★', $rating) }}{{ str_repeat('☆', 5-$rating) }}
                                                </span>
                                                <span class="text-xs text-gray-500">({{ $rating }}/5)</span>
                                            @else
                                                <span class="text-gray-500 text-xs">بدون تقييم</span>
                                            @endif
                                        </td>
                                        <td class="p-3 text-gray-700">
                                            @if($projectName)
                                                <div class="text-xs">مشروع: <span class="font-medium">{{ $projectName }}</span></div>
                                            @endif
                                            @if($f->donation_id)
                                                <div class="text-xs">تبرع #: <span class="font-medium">{{ $f->donation_id }}</span></div>
                                            @endif
                                            @if(!$projectName && !$f->donation_id)
                                                <span class="text-xs text-gray-500">عام</span>
                                            @endif
                                        </td>
                                        <td class="p-3">
                                            <div class="text-gray-700 whitespace-pre-wrap">
                                                {{ \Illuminate\Support\Str::limit($f->message ?? '', 160) }}
                                            </div>
                                        </td>
                                        <td class="p-3 text-gray-600">
                                            {{ optional($f->created_at)->format('Y-m-d H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $feedback->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>

            {{-- Project Reviews --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold">مراجعات المشاريع (Project Reviews)</h3>
                    <div class="text-xs text-gray-500">
                        الصفحة: {{ method_exists($projectReviews, 'currentPage') ? $projectReviews->currentPage() : 1 }}
                    </div>
                </div>

                @if($projectReviews->count() === 0)
                    <div class="text-gray-600 text-sm">لا توجد مراجعات مشاريع حالياً.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b text-gray-700">
                                    <th class="text-right p-3">#</th>
                                    <th class="text-right p-3">المتبرع</th>
                                    <th class="text-right p-3">المشروع</th>
                                    <th class="text-right p-3">التقييم</th>
                                    <th class="text-right p-3">التعليق</th>
                                    <th class="text-right p-3">التاريخ</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach($projectReviews as $r)
                                    @php
                                        $dname = $r->donor?->user?->name ?? 'غير معروف';
                                        $pname = $r->project?->name ?? 'غير معروف';
                                        $rating = (int) ($r->rating ?? 0);
                                    @endphp
                                    <tr>
                                        <td class="p-3">{{ $r->id }}</td>
                                        <td class="p-3">{{ $dname }}</td>
                                        <td class="p-3">{{ $pname }}</td>
                                        <td class="p-3">
                                            <span class="text-amber-600">
                                                {{ str_repeat('★', $rating) }}{{ str_repeat('☆', 5-$rating) }}
                                            </span>
                                            <span class="text-xs text-gray-500">({{ $rating }}/5)</span>
                                        </td>
                                        <td class="p-3 text-gray-700">
                                            {{ \Illuminate\Support\Str::limit($r->comment ?? '', 180) }}
                                        </td>
                                        <td class="p-3 text-gray-600">
                                            {{ optional($r->created_at)->format('Y-m-d H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $projectReviews->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>