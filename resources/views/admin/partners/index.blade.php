<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
               
                <div>
                    <h2 class="font-semibold text-xl leading-tight">
                        شركاء العمل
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
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:underline">
                    عرض الموقع
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- شريط علوي: عنوان + زر إضافة --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold">قائمة شركاء العمل</h3>

                    <a href="{{ route('admin.partners.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        + إضافة شريك جديد
                    </a>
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

            {{-- جدول الشركاء --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(empty($partners) || $partners->count() === 0)
                    <div class="text-gray-600">
                        لا يوجد شركاء حتى الآن.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b bg-gray-50 text-gray-700">
                                    <th class="text-right p-3">الشعار</th>
                                    <th class="text-right p-3">الاسم</th>
                                    <th class="text-right p-3">النوع</th>
                                    <th class="text-right p-3">الحالة</th>
                                    <th class="text-right p-3">حالة الموافقة</th>
                                    <th class="text-right p-3">تاريخ الإضافة</th>
                                    <th class="text-right p-3">إجراءات</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach($partners as $partner)
                                    @php
                                        $typeLabel = match($partner->type) {
                                            'training' => 'تدريب',
                                            'projects' => 'مشاريع',
                                            'equipment' => 'معدات',
                                            'media' => 'إعلامي',
                                            'payment' => 'بوابة دفع',
                                            default => 'أخرى',
                                        };

                                        $activeClass = $partner->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
                                        $activeLabel = $partner->is_active ? 'نشط' : 'متوقف';

                                        $approveClass = $partner->is_approved ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700';
                                        $approveLabel = $partner->is_approved ? 'مقبول' : 'قيد المراجعة';
                                    @endphp

                                    <tr>
                                        {{-- الشعار --}}
                                        <td class="p-3">
                                            @if($partner->logo)
                                                <img
                                                    src="{{ asset('storage/' . $partner->logo) }}"
                                                    alt="Logo"
                                                    class="h-11 w-11 rounded-md object-cover border"
                                                >
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>

                                        <td class="p-3 font-semibold text-gray-900">{{ $partner->name }}</td>
                                        <td class="p-3">{{ $typeLabel }}</td>

                                        <td class="p-3">
                                            <span class="inline-flex px-2 py-1 rounded text-xs {{ $activeClass }}">
                                                {{ $activeLabel }}
                                            </span>
                                        </td>

                                        <td class="p-3">
                                            <span class="inline-flex px-2 py-1 rounded text-xs {{ $approveClass }}">
                                                {{ $approveLabel }}
                                            </span>
                                        </td>

                                        <td class="p-3">{{ optional($partner->created_at)->format('Y-m-d') }}</td>

                                        <td class="p-3">
                                            <div class="flex flex-wrap gap-2">

                                                {{-- تقارير الشريك --}}
                                                <a href="{{ route('admin.partner_reports.index', ['partner_id' => $partner->id]) }}"
                                                   class="inline-flex items-center px-3 py-1 bg-white border rounded-md hover:bg-gray-50 text-xs">
                                                    📄 تقارير
                                                </a>

                                                {{-- موافقة (فقط إذا غير معتمد) --}}
                                                @if(!$partner->is_approved)
                                                    <form action="{{ route('admin.partners.approve', $partner->id) }}" method="POST">
                                                        @csrf
                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center px-3 py-1 bg-green-600 text-white rounded-md hover:bg-green-700 text-xs"
                                                        >
                                                            ✔️ موافقة
                                                        </button>
                                                    </form>
                                                @endif

                                                {{-- رفض --}}
                                                <form action="{{ route('admin.partners.reject', $partner->id) }}" method="POST">
                                                    @csrf
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center px-3 py-1 bg-white border rounded-md hover:bg-gray-50 text-xs"
                                                    >
                                                        🚫 رفض
                                                    </button>
                                                </form>

                                                {{-- تعديل --}}
                                                <a href="{{ route('admin.partners.edit', $partner->id) }}"
                                                   class="inline-flex items-center px-3 py-1 bg-white border rounded-md hover:bg-gray-50 text-xs">
                                                    ✏️ تعديل
                                                </a>

                                                {{-- حذف --}}
                                                <form action="{{ route('admin.partners.destroy', $partner->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('هل تريد حذف هذا الشريك فعلاً؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 text-xs"
                                                    >
                                                        🗑 حذف
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($partners, 'links'))
                        <div class="mt-4">
                            {{ $partners->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</x-app-layout>