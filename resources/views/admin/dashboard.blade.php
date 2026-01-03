<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">

                <div>
                    <h2 class="font-semibold text-xl leading-tight">
                        لوحة تحكم الأدمن
                    </h2>
                    <div class="text-sm text-gray-500 mt-0.5">
                        إدارة منصة يد تعطي ويد تبني
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:underline">
                    الموقع العام
                </a>
                <a href="{{ route('admin.projects.index') }}" class="text-sm text-indigo-600 hover:underline">
                    المشاريع
                </a>
                <a href="{{ route('admin.beneficiary_requests.index') }}"
                    class="text-sm text-indigo-600 hover:underline">
                    طلبات المستفيدين
                </a>
                <a href="{{ route('admin.partners.index') }}" class="text-sm text-indigo-600 hover:underline">
                    شركاء العمل
                </a>
                <a href="{{ route('admin.contact_messages.index') }}" class="text-sm text-indigo-600 hover:underline">
                    رسائل التواصل
                </a>
                <a href="{{ route('admin.donor_insights.index') }}" class="text-sm text-indigo-600 hover:underline">
                    اقتراحات وتقييمات المتبرعين</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- كروت الإحصائيات --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 mb-1">إجمالي المستخدمين</div>
                    <div class="text-2xl font-bold">{{ $totalUsers }}</div>
                    <div class="text-xs text-gray-500 mt-1">كل الحسابات المسجلة</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 mb-1">عدد المتبرعين</div>
                    <div class="text-2xl font-bold text-green-600">{{ $totalDonors }}</div>
                    <div class="text-xs text-gray-500 mt-1">حسابات تحمل دور متبرع</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500 mb-1">عدد المشاريع</div>
                    <div class="text-2xl font-bold text-indigo-700">{{ $totalProjects }}</div>
                    <div class="text-xs text-gray-500 mt-1">جميع المشاريع في النظام</div>
                </div>
            </div>

            {{-- روابط إدارة سريعة --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">إدارة المحتوى</h3>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.projects.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        المشاريع
                    </a>

                    <a href="{{ route('admin.beneficiaries.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50">
                        المستفيدون
                    </a>

                    <a href="{{ route('admin.beneficiary_requests.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50">
                        طلبات المستفيدين
                    </a>

                    <a href="{{ route('admin.partner_reports.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50">
                        تقارير الشركاء
                    </a>

                    <a href="{{ route('admin.partners.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50">
                        شركاء العمل
                    </a>
                    <a href="{{ route('admin.donor_insights.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50">
                        اقتراحات وتقييمات المتبرعين
                    </a>
                    <a href="{{ route('admin.contact_messages.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-white border rounded-md hover:bg-gray-50">
                        رسائل التواصل
                    </a>
                </div>
            </div>

            {{-- قسم ترحيبي --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-2">أهلاً بك في لوحة الأدمن 👋</h3>
                <p class="text-sm text-gray-600 leading-relaxed">
                    من هنا يمكنك إدارة المشاريع التي ستظهر في الصفحة الرئيسية كـ "فرص تبرع مميزة"،
                    إضافة إلى التحكم بالمحتوى والبيانات الأخرى.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>