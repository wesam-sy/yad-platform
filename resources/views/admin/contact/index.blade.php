<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl leading-tight">رسائل التواصل</h2>
                <div class="text-sm text-gray-500 mt-0.5">
                    استعراض رسائل المتبرعين والمستفيدين والشركاء
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600 hover:underline">
                    لوحة التحكم
                </a>
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:underline">
                    الموقع العام
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- فلاتر وبحث --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div class="md:col-span-2">
                        <label class="block text-sm text-gray-600 mb-1">بحث</label>
                        <input
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="ابحث بالاسم أو البريد أو نص الرسالة..."
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        />
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">الحالة</label>
                        <select
                            name="status"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">كل الحالات</option>
                            @foreach(['new'=>'جديدة','read'=>'مقروءة','replied'=>'تم الرد','archived'=>'مؤرشفة'] as $k => $v)
                                <option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-1">نوع الاستفسار</label>
                        <input
                            name="type"
                            value="{{ request('type') }}"
                            placeholder="مثال: استفسار عام"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        />
                    </div>

                    <div class="md:col-span-4 flex items-center gap-3 mt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                        >
                            تطبيق
                        </button>

                        <a
                            href="{{ route('admin.contact_messages.index') }}"
                            class="text-sm text-gray-600 hover:underline"
                        >
                            مسح الفلاتر
                        </a>
                    </div>
                </form>
            </div>

            {{-- قائمة الرسائل --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold">الرسائل</h3>
                        <div class="text-sm text-gray-500">
                            الإجمالي: {{ $messages->total() }}
                        </div>
                    </div>
                </div>

                <div class="divide-y">
                    @forelse($messages as $m)
                        <a href="{{ route('admin.contact_messages.show', $m) }}"
                           class="block p-6 hover:bg-gray-50 transition">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <div class="font-semibold text-gray-900 truncate">
                                            {{ $m->name }}
                                        </div>
                                        <span class="text-xs text-gray-500">•</span>
                                        <div class="text-sm text-gray-600 truncate">
                                            {{ $m->email }}
                                        </div>
                                    </div>

                                    <div class="text-sm text-gray-600 mt-1">
                                        <span class="font-medium">النوع:</span> {{ $m->type }}
                                    </div>

                                    <div class="text-sm text-gray-700 mt-2 line-clamp-2">
                                        {{ $m->message }}
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 shrink-0">
                                    <span class="text-xs text-gray-500">
                                        {{ $m->created_at->format('Y-m-d H:i') }}
                                    </span>

                                    @php
                                        $badge = match($m->status){
                                            'new' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            'read' => 'bg-blue-50 text-blue-800 border-blue-200',
                                            'replied' => 'bg-green-50 text-green-800 border-green-200',
                                            'archived' => 'bg-gray-100 text-gray-700 border-gray-200',
                                            default => 'bg-gray-100 text-gray-700 border-gray-200',
                                        };
                                        $label = match($m->status){
                                            'new' => 'جديدة',
                                            'read' => 'مقروءة',
                                            'replied' => 'تم الرد',
                                            'archived' => 'مؤرشفة',
                                            default => $m->status,
                                        };
                                    @endphp

                                    <span class="text-xs px-2 py-1 rounded border {{ $badge }}">
                                        {{ $label }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-6 text-sm text-gray-500">
                            لا توجد رسائل حالياً.
                        </div>
                    @endforelse
                </div>

                @if($messages->hasPages())
                    <div class="p-6 border-t">
                        {{ $messages->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>