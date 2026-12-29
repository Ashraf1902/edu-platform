<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $stats = [
            ['icon' => '🎯', 'value' => 5, 'suffix' => '', 'label' => 'سنوات خبرة'],
            ['icon' => '🏆', 'value' => 97, 'suffix' => '%', 'label' => 'نسبة نجاح'],
            ['icon' => '🚀', 'value' => 150, 'suffix' => '+', 'label' => 'معلم'],
            ['icon' => '👥', 'value' => 25, 'suffix' => 'K+', 'label' => 'طالب'],
        ];

        return view('pages.about', compact('stats'));
    }

    public function faq()
    {
        $faqs = [
            [
                'q' => 'كيف يمكنني التسجيل في المنصة؟',
                'a' => 'بإمكانك التسجيل مجاناً خلال دقيقة عبر البريد الإلكتروني ورقم الهاتف، ثم اختيار الصف الدراسي المناسب.',
            ],
            [
                'q' => 'هل الدروس مسجّلة أم مباشرة؟',
                'a' => 'نوفر النوعين: دروس مسجلة يمكن مشاهدتها في أي وقت، بالإضافة إلى جلسات مباشرة دورية حسب خطة الاشتراك.',
            ],
            [
                'q' => 'هل يمكنني تحميل الدروس؟',
                'a' => 'يمكنك تحميل الملخصات وملفات PDF المرفقة، أما الفيديوهات فمتاحة للمشاهدة داخل المنصة فقط لحماية حقوق المعلمين.',
            ],
            [
                'q' => 'كيف يمكنني الدفع؟',
                'a' => 'يتم تأكيد الطلب يدوياً عبر التحويل البنكي أو نقاط البيع المعتمدة، وتتاح أيضاً محاكاة فورية لتجربة تدفق الاشتراك دون خصم أي مبلغ.',
            ],
            [
                'q' => 'هل يمكنني إلغاء الاشتراك؟',
                'a' => 'نعم، يمكنك إلغاء الاشتراك في أي وقت من صفحة الإعدادات، وسيستمر وصولك حتى نهاية المدة المدفوعة.',
            ],
            [
                'q' => 'هل تصدر شهادات إتمام؟',
                'a' => 'نعم، تحصل على شهادة إتمام معتمدة بعد إنهاء كل دورة بنجاح واجتياز الاختبار النهائي الخاص بها.',
            ],
            [
                'q' => 'ما هي متطلبات الجهاز؟',
                'a' => 'تعمل المنصة على أي متصفح حديث على الكمبيوتر أو الهاتف أو التابلت، مع اتصال إنترنت مستقر لا يقل عن 2 ميجابت.',
            ],
        ];

        return view('pages.faq', compact('faqs'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], [], [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الهاتف',
            'subject' => 'الموضوع',
            'message' => 'الرسالة',
        ]);

        ContactMessage::create($request->only('name', 'email', 'phone', 'subject', 'message'));

        // In a real app: dispatch a mail/notification here.
        return back()->with('status', 'تم إرسال رسالتك بنجاح، سنعود إليك خلال 24 ساعة.');
    }
}
