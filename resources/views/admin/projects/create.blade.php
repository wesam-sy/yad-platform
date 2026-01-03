<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
             
                <div>
                    <h2 class="font-semibold text-xl leading-tight">
                        إضافة مشروع جديد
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
                <a href="{{ route('admin.projects.index') }}" class="text-sm text-indigo-600 hover:underline">
                    المشاريع
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- أخطاء عامة --}}
            @if($errors->any())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <ul class="list-disc ms-5 text-sm text-red-700 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">بيانات المشروع</h3>

                <form action="{{ route('admin.projects.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-5">
                    @csrf

                    {{-- المستفيد --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            المستفيد المرتبط بالمشروع (للاستخدام الداخلي)
                        </label>

                        <select name="beneficiary_id"
                                class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">اختر المستفيد</option>
                            @foreach($beneficiaries as $beneficiary)
                                <option value="{{ $beneficiary->id }}"
                                    @selected(old('beneficiary_id') == $beneficiary->id)>
                                    {{ $beneficiary->user->name ?? ('مستفيد #' . $beneficiary->id) }}
                                </option>
                            @endforeach
                        </select>

                        @error('beneficiary_id')
                            <div class="text-red-700 text-xs mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- نوع المشروع --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            نوع المشروع
                        </label>

                        <select name="project_type_id"
                                class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">بدون تصنيف</option>
                            @foreach($projectTypes as $type)
                                <option value="{{ $type->id }}"
                                    @selected(old('project_type_id') == $type->id)>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('project_type_id')
                            <div class="text-red-700 text-xs mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- اسم المشروع --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            اسم المشروع
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @error('name') <div class="text-red-700 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- وصف المشروع --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            وصف المشروع
                        </label>
                        <textarea name="description" rows="3"
                                  class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                        @error('description') <div class="text-red-700 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- تصنيف المشروع --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            تصنيف المشروع
                        </label>
                        <select name="category"
                                class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">اختر التصنيف</option>
                            <option value="مشروع صغير"  @selected(old('category') === 'مشروع صغير')>مشروع صغير</option>
                            <option value="مشروع متوسط" @selected(old('category') === 'مشروع متوسط')>مشروع متوسط</option>
                            <option value="مشروع كبير"  @selected(old('category') === 'مشروع كبير')>مشروع كبير</option>
                            <option value="مشروع عائلي" @selected(old('category') === 'مشروع عائلي')>مشروع عائلي</option>
                            <option value="أخرى"        @selected(old('category') === 'أخرى')>أخرى</option>
                        </select>
                        @error('category') <div class="text-red-700 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- صور متعددة --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            صور المشروع (يمكنك اختيار أكثر من صورة)
                        </label>
                        <input type="file" name="main_image[]" accept="image/*" multiple
                               class="block w-full text-sm text-gray-700">
                        @error('main_image') <div class="text-red-700 text-xs mt-1">{{ $message }}</div> @enderror
                        @error('main_image.*') <div class="text-red-700 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- الموقع --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            الموقع / المنطقة
                        </label>
                        <input type="text" name="location" value="{{ old('location') }}"
                               class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @error('location') <div class="text-red-700 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- الميزانية --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            الميزانية التقديرية (هدف التبرع)
                        </label>
                        <input type="number" step="0.01" name="total_budget" value="{{ old('total_budget') }}"
                               class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @error('total_budget') <div class="text-red-700 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- حالة المشروع --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            حالة المشروع
                        </label>
                        <select name="status"
                                class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="planned"     @selected(old('status') === 'planned')>مخطط</option>
                            <option value="in_progress" @selected(old('status') === 'in_progress')>قيد التنفيذ</option>
                            <option value="completed"   @selected(old('status') === 'completed')>مكتمل</option>
                            <option value="on_hold"     @selected(old('status') === 'on_hold')>معلق</option>
                            <option value="failed"      @selected(old('status') === 'failed')>لم يكتمل</option>
                        </select>
                        @error('status') <div class="text-red-700 text-xs mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- التواريخ --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                تاريخ البدء
                            </label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}"
                                   class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @error('start_date') <div class="text-red-700 text-xs mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                تاريخ الانتهاء
                            </label>
                            <input type="date" name="end_date" value="{{ old('end_date') }}"
                                   class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @error('end_date') <div class="text-red-700 text-xs mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- الأزرار --}}
                    <div class="flex items-center gap-3 pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                        >
                            حفظ المشروع
                        </button>

                        <a
                            href="{{ route('admin.projects.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50"
                        >
                            إلغاء
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>