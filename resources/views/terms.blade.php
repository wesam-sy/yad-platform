<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl leading-tight">
                الشروط والأحكام
            </h2>
            <div class="text-sm text-gray-500 mt-0.5">
                استخدامك للموقع يعني موافقتك على الشروط التالية
            </div>
        </div>
    </x-slot>

    <div class="py-8" dir="rtl">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6 space-y-6 text-gray-800 leading-relaxed">

                <p class="text-sm text-gray-500">
                    آخر تحديث: {{ date('Y-m-d') }}
                </p>

                <section>
                    <h3 class="font-semibold text-lg mb-2">1. القبول بالشروط</h3>
                    <p>
                        باستخدامك لموقع <strong>يد تعطي ويد تبني</strong> فإنك تقر بموافقتك
                        على هذه الشروط والأحكام. في حال عدم الموافقة، يرجى التوقف عن استخدام الموقع.
                    </p>
                </section>

                <section>
                    <h3 class="font-semibold text-lg mb-2">2. طبيعة المنصة</h3>
                    <p>
                        منصة يد تعطي ويد تبني هي منصة خيرية تهدف إلى تسهيل التبرعات
                        ودعم المشاريع الإنسانية واستقبال طلبات المستفيدين،
                        ولا تعتبر جهة مصرفية أو مالية.
                    </p>
                </section>

                <section>
                    <h3 class="font-semibold text-lg mb-2">3. التبرعات</h3>
                    <ul class="list-disc pr-6 space-y-1">
                        <li>جميع التبرعات تتم برغبة المتبرع الكاملة.</li>
                        <li>تلتزم المنصة بتوجيه التبرعات للمشاريع المعلنة حسب الإمكانيات.</li>
                        <li>لا تضمن المنصة تحقيق نتائج محددة، مع الالتزام بالشفافية.</li>
                    </ul>
                </section>

                <section>
                    <h3 class="font-semibold text-lg mb-2">4. طلبات المستفيدين</h3>
                    <ul class="list-disc pr-6 space-y-1">
                        <li>تخضع جميع الطلبات للمراجعة والتقييم.</li>
                        <li>تقديم الطلب لا يعني ضمان القبول أو الدعم.</li>
                        <li>يحق للإدارة قبول أو رفض أي طلب دون إبداء الأسباب.</li>
                    </ul>
                </section>

                <section>
                    <h3 class="font-semibold text-lg mb-2">5. المعلومات الشخصية</h3>
                    <p>
                        يلتزم المستخدم بتقديم معلومات صحيحة ودقيقة،
                        ويتحمل المسؤولية الكاملة عن أي بيانات غير صحيحة.
                    </p>
                </section>

                <section>
                    <h3 class="font-semibold text-lg mb-2">6. التواصل</h3>
                    <p>
                        يتم التواصل مع المستخدمين عبر رقم الهاتف أو الوسائل المتاحة في النظام،
                        ويحق للإدارة تجاهل أي تواصل غير لائق أو مخالف.
                    </p>
                </section>

                <section>
                    <h3 class="font-semibold text-lg mb-2">7. استخدام الموقع</h3>
                    <ul class="list-disc pr-6 space-y-1">
                        <li>يُمنع استخدام الموقع لأي غرض مخالف للأنظمة.</li>
                        <li>يُمنع نشر محتوى مسيء أو مضلل.</li>
                        <li>يُمنع محاولة اختراق أو تعطيل الموقع.</li>
                    </ul>
                </section>

                <section>
                    <h3 class="font-semibold text-lg mb-2">8. الملكية الفكرية</h3>
                    <p>
                        جميع محتويات الموقع من نصوص وتصاميم وشعارات
                        محفوظة للمنصة، ولا يجوز استخدامها دون إذن مسبق.
                    </p>
                </section>

                <section>
                    <h3 class="font-semibold text-lg mb-2">9. إخلاء المسؤولية</h3>
                    <p>
                        تسعى المنصة لتقديم معلومات دقيقة،
                        لكنها لا تضمن خلو المحتوى من الأخطاء،
                        ولا تتحمل أي أضرار ناتجة عن استخدام الموقع.
                    </p>
                </section>

                <section>
                    <h3 class="font-semibold text-lg mb-2">10. التعديلات</h3>
                    <p>
                        يحق لإدارة الموقع تعديل هذه الشروط في أي وقت،
                        ويتم نشر التحديثات في هذه الصفحة.
                    </p>
                </section>

                <section>
                    <h3 class="font-semibold text-lg mb-2">11. القانون المعمول به</h3>
                    <p>
                        تخضع هذه الشروط وتُفسّر وفق القوانين المعمول بها
                        في الدولة التي تعمل بها المنصة.
                    </p>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>