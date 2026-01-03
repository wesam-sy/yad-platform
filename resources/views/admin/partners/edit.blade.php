<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
            
                <div>
                    <h2 class="font-semibold text-xl leading-tight">
                        تعديل الشريك
                    </h2>
                    <div class="text-sm text-gray-500 mt-0.5">
                        {{ $partner->name }}
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 hover:underline">
                    لوحة التحكم
                </a>
                <a href="{{ route('admin.partners.index') }}" class="text-sm text-indigo-600 hover:underline">
                    شركاء العمل
                </a>
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:underline">
                    عرض الموقع
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- أخطاء التحقق --}}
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
                <h3 class="font-semibold mb-4">تعديل بيانات الشريك</h3>

                <form method="POST"
                      action="{{ route('admin.partners.update', $partner->id) }}"
                      enctype="multipart/form-data"
                      class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- الاسم --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">اسم الشريك</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $partner->name) }}"
                            required
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    {{-- النوع --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">نوع الشريك</label>
                        <select
                            name="type"
                            required
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="training"  @selected(old('type', $partner->type) === 'training')>تدريب مهني</option>
                            <option value="projects"  @selected(old('type', $partner->type) === 'projects')>جمعية / تنفيذ مشاريع</option>
                            <option value="equipment" @selected(old('type', $partner->type) === 'equipment')>معدات وأدوات</option>
                            <option value="payment"   @selected(old('type', $partner->type) === 'payment')>بوابة دفع</option>
                            <option value="media"     @selected(old('type', $partner->type) === 'media')>شريك إعلامي</option>
                        </select>
                    </div>

                    {{-- الشعار الحالي --}}
                    @if($partner->logo)
                        <div>
                            <div class="text-sm font-medium text-gray-700 mb-2">الشعار الحالي</div>
                            <img
                                src="{{ asset('storage/'.$partner->logo) }}"
                                alt="شعار الشريك"
                                class="h-20 w-auto rounded-lg border"
                            >
                        </div>
                    @endif

                    {{-- رفع شعار جديد --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">رفع شعار جديد (اختياري)</label>
                        <input
                            type="file"
                            name="logo"
                            accept="image/*"
                            class="block w-full text-sm text-gray-700"
                        >
                    </div>

                    {{-- الموقع --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">الموقع الإلكتروني</label>
                        <input
                            type="text"
                            name="website"
                            value="{{ old('website', $partner->website) }}"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    {{-- الهاتف --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">رقم التواصل</label>
                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone', $partner->phone) }}"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    {{-- البريد --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', $partner->email) }}"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    {{-- الوصف --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">وصف الشريك</label>
                        <textarea
                            name="description"
                            rows="3"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >{{ old('description', $partner->description) }}</textarea>
                    </div>

                    {{-- الحالة --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">الحالة</label>
                        <select
                            name="is_active"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="1" @selected((string)old('is_active', $partner->is_active ? '1' : '0') === '1')>نشط</option>
                            <option value="0" @selected((string)old('is_active', $partner->is_active ? '1' : '0') === '0')>متوقف</option>
                        </select>
                    </div>

                    {{-- الأزرار --}}
                    <div class="flex items-center gap-3 pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                        >
                            تحديث البيانات
                        </button>

                        <a
                            href="{{ route('admin.partners.index') }}"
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