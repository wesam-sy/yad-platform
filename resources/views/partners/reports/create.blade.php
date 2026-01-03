<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
             
                <h2 class="font-semibold text-xl leading-tight">
                    إضافة تقرير جديد
                </h2>
            </div>

            <a href="{{ route('partners.dashboard') }}"
               class="text-sm text-indigo-600 hover:underline">
                الرجوع للوحة الشريك
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- تنبيه الأخطاء --}}
            @if($errors->any())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-red-700 font-semibold mb-2">تحقق من البيانات:</div>
                    <ul class="list-disc ms-5 space-y-1 text-red-700 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- الفورم --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold">بيانات التقرير</h3>

                    <a href="{{ route('partners.reports.index') }}"
                       class="text-indigo-600 hover:underline text-sm">
                        استعراض التقارير
                    </a>
                </div>

                <form method="POST" action="{{ route('partners.reports.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">عنوان التقرير</label>
                        <input
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="مثال: تقرير شهر ديسمبر"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">المشروع المرتبط (اختياري)</label>
                        <select
                            name="project_id"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">— لا يوجد —</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ملخّص التقرير</label>
                        <textarea
                            name="summary"
                            rows="6"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="اشرح ما تم إنجازه، المشتريات، التدريب، التحديات، إلخ."
                        >{{ old('summary') }}</textarea>
                    </div>

                    <div class="flex items-center gap-3">
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                        >
                            إرسال للتقييم
                        </button>

                        <a href="{{ route('partners.dashboard') }}"
                           class="text-sm text-gray-600 hover:underline">
                            إلغاء
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>