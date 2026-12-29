<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('order_index')->withCount('orders')->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.form', ['plan' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']).'-'.uniqid();

        Plan::create($data);

        return redirect()->route('admin.plans')->with('status', 'تم إنشاء الخطة بنجاح.');
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.form', compact('plan'));
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $plan->update($this->validated($request));

        return redirect()->route('admin.plans')->with('status', 'تم تحديث الخطة بنجاح.');
    }

    public function destroy(Plan $plan): RedirectResponse
    {
        abort_if($plan->orders()->exists(), 403, 'لا يمكن حذف خطة تم شراؤها من قبل طلاب.');

        $plan->delete();

        return redirect()->route('admin.plans')->with('status', 'تم حذف الخطة.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'period_label' => ['required', 'string', 'max:50'],
            'period_months' => ['required', 'integer', 'min:1'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'is_featured' => ['nullable', 'boolean'],
            'order_index' => ['required', 'integer', 'min:1'],
            'features' => ['required', 'string'],
        ], [], [
            'name' => 'اسم الخطة', 'price' => 'السعر', 'period_label' => 'وصف المدة',
            'period_months' => 'عدد الأشهر', 'discount_percent' => 'نسبة الخصم',
            'order_index' => 'ترتيب العرض', 'features' => 'المزايا',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['discount_percent'] = $data['discount_percent'] ?? 0;
        $data['features'] = array_values(array_filter(array_map('trim', explode("\n", $data['features']))));

        return $data;
    }
}
