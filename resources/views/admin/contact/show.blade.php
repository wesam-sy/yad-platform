<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl leading-tight">تفاصيل رسالة التواصل</h2>
            <div class="text-sm text-gray-500 mt-0.5">
                عرض وقراءة رسالة واردة من نموذج التواصل
            </div>
        </div>
    </x-slot>

    <div class="py-6" dir="rtl">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- محتوى الرسالة --}}
            <div class="bg-white shadow-sm rounded-lg p-6 space-y-3">
                <p><strong>الاسم:</strong> {{ $contactMessage->name }}</p>
                <p><strong>الإيميل:</strong> {{ $contactMessage->email }}</p>
                <p><strong>نوع الاستفسار:</strong> {{ $contactMessage->type }}</p>
                <p><strong>تاريخ الإرسال:</strong> {{ $contactMessage->created_at->format('Y-m-d H:i') }}</p>

                <hr>

                <div class="whitespace-pre-wrap text-gray-800">
                    {{ $contactMessage->message }}
                </div>
            </div>

            {{-- إجراءات --}}
            <div class="bg-white shadow-sm rounded-lg p-6 flex flex-wrap gap-3 items-center">

                {{-- mailto --}}
                <p><strong>رقم الهاتف:</strong> {{ $contactMessage->phone }}</p>

                <div>
                    {{-- اتصال --}}
                    <a href="tel:{{ $contactMessage->phone }}" class="px-4 py-2 border rounded-md">
                        📞 اتصال
                    </a>

                    {{-- واتساب --}}
                    <a href="https://wa.me/967{{ ltrim($contactMessage->phone, '0') }}" target="_blank"
                        class="px-4 py-2 bg-green-600 text-white rounded-md">
                        💬 واتساب
                    </a>
                </div>

                {{-- تحديث الحالة --}}
                <form method="POST" action="{{ route('admin.contact_messages.status', $contactMessage) }}"
                    class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')

                    <select name="status"
                        class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach(['new' => 'جديدة', 'read' => 'مقروءة', 'replied' => 'تم الرد', 'archived' => 'مؤرشفة'] as $k => $v)
                            <option value="{{ $k }}" @selected($contactMessage->status === $k)>
                                {{ $v }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        تحديث الحالة
                    </button>
                </form>

                {{-- رجوع --}}
                <a href="{{ route('admin.contact_messages.index') }}" class="text-sm text-gray-600 hover:underline">
                    رجوع للقائمة
                </a>
            </div>

        </div>
    </div>
</x-app-layout>