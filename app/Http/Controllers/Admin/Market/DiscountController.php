<?php

namespace App\Http\Controllers\Admin\Market;

use App\Models\User;
use App\Models\Market\Copan;
use Illuminate\Http\Request;
use App\Models\Market\Product;
use App\Models\Market\AmazingSale;
use App\Http\Controllers\Controller;
use App\Models\Market\CommonDiscount;
use App\Http\Requests\Admin\Market\CopanRequest;
use App\Http\Requests\Admin\Market\AmazingSaleRequest;
use App\Http\Requests\Admin\Market\CommonDiscountRequest;

class DiscountController extends Controller
{
    public function copan()
    {
        $copans = Copan::all();
        return view('admin.Market.discount.copan', compact('copans'));
    }
    public function copanCreate()
    {
        $users = User::all();
        return view('admin.Market.discount.copan-create', compact('users'));
    }
    public function copanStore(CopanRequest $request)
    {
        $inputs = $request->validated();

        $lenth = strlen($request->start_date) - 3;
        $realTimestampStart = substr($request->start_date, 0, $lenth);
        $inputs['start_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        $lenth = strlen($request->end_date) - 3;
        $realTimestampStart = substr($request->end_date, 0, $lenth);
        $inputs['end_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        if($inputs['type'] == 0){
            $inputs['user_id'] = null;
        }
        $copan = Copan::create($inputs);

        return redirect()->route('admin.market.discount.copan')->with('swal-success', 'کد تخفیف شما با موفقیت ثبت شد');

    }

    public function copanEdit(Copan $copan)
    {
        $users = User::all();
        return view('admin.Market.discount.copan-edit', compact('users' , 'copan'));
    }

    public function copanUpdate(CopanRequest $request, Copan $copan)
    {
        $inputs = $request->validated();

        $lenth = strlen($request->start_date) - 3;
        $realTimestampStart = substr($request->start_date, 0, $lenth);
        $inputs['start_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        $lenth = strlen($request->end_date) - 3;
        $realTimestampStart = substr($request->end_date, 0, $lenth);
        $inputs['end_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        if($inputs['type'] == 0){
            $inputs['user_id'] = null;
        }
        $copan->update($inputs);
        return redirect()->route('admin.market.discount.copan')->with('swal-success', ' کد تخفیف  شما با موفقیت ویرایش شد');

    }
    public function copanDestroy(Copan $copan)
    {

        $copan->delete();
        return redirect()->route('admin.market.discount.copan')->with('swal-success', 'کد تخفیف شما با موفقیت حذف شد');

    }
    public function commonDiscount()
    {
        $commonDiscounts = CommonDiscount::all();
        return view('admin.Market.discount.common', compact('commonDiscounts'));
    }

    public function commonDiscountCreate()
    {
        return view('admin.Market.discount.common-create');
    }

    public function commonDiscountstore(CommonDiscountRequest $request)
    {
        $inputs = $request->validated();

        $lenth = strlen($request->start_date) - 3;
        $realTimestampStart = substr($request->start_date, 0, $lenth);
        $inputs['start_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        $lenth = strlen($request->end_date) - 3;
        $realTimestampStart = substr($request->end_date, 0, $lenth);
        $inputs['end_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        $commonDiscount = CommonDiscount::create($inputs);

        return redirect()->route('admin.market.discount.commonDiscount')->with('swal-success', ' تخفیف عمومی شما با موفقیت ثبت شد');

    }

    public function commonDiscountUpdate(CommonDiscountRequest $request, CommonDiscount $commonDiscount)
    {
        $inputs = $request->validated();

        $lenth = strlen($request->start_date) - 3;
        $realTimestampStart = substr($request->start_date, 0, $lenth);
        $inputs['start_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        $lenth = strlen($request->end_date) - 3;
        $realTimestampStart = substr($request->end_date, 0, $lenth);
        $inputs['end_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        $commonDiscount->update($inputs);
        return redirect()->route('admin.market.discount.commonDiscount')->with('swal-success', ' تخفیف عمومی شما با موفقیت ویرایش شد');

    }

    public function commonDiscountEdit(CommonDiscount $commonDiscount)
    {
        return view('admin.Market.discount.common-edit', compact('commonDiscount'));

    }

    public function commonDiscountDestroy(CommonDiscount $commonDiscount)
    {

        $commonDiscount->delete();
        return redirect()->route('admin.market.discount.commonDiscount')->with('swal-success', ' تخفیف عمومی شما با موفقیت حذف شد');

    }

    public function amazingSale()
    {
        $amazingSales = AmazingSale::orderBy('id', 'desc')->get();
        return view('admin.Market.discount.amazing', compact('amazingSales'));
    }
    public function amazingSaleCreate()
    {
        $products = Product::orderBy('id', 'desc')->get();
        return view('admin.Market.discount.amazingSale-create', compact('products'));
    }

    public function amazingSaleStore(AmazingSaleRequest $request)
    {
        $inputs = $request->validated();

        $lenth = strlen($request->start_date) - 3;
        $realTimestampStart = substr($request->start_date, 0, $lenth);
        $inputs['start_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        $lenth = strlen($request->end_date) - 3;
        $realTimestampStart = substr($request->end_date, 0, $lenth);
        $inputs['end_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        $amazingSale = AmazingSale::create($inputs);

        return redirect()->route('admin.market.discount.amazingSale')->with('swal-success', ' تخفیف شگفت انگیز شما با موفقیت ثبت شد');

    }

    public function amazingSaleEdit(AmazingSale $amazingSale)
    {
        $products = Product::orderBy('id', 'desc')->get();
        return view('admin.Market.discount.amazingSale-edit', compact('products', 'amazingSale'));
    }

    public function amazingSaleUpdate(AmazingSaleRequest $request, AmazingSale $amazingSale)
    {
        $inputs = $request->validated();

        $lenth = strlen($request->start_date) - 3;
        $realTimestampStart = substr($request->start_date, 0, $lenth);
        $inputs['start_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        $lenth = strlen($request->end_date) - 3;
        $realTimestampStart = substr($request->end_date, 0, $lenth);
        $inputs['end_date'] = date("Y-m-d H:i:s", (int) $realTimestampStart);

        $amazingSale->update($inputs);
        return redirect()->route('admin.market.discount.amazingSale')->with('swal-success', ' تخفیف شگفت انگیز شما با موفقیت ویرایش شد');

    }

    public function amazingSaleDestroy(AmazingSale $amazingSale)
    {

        $amazingSale->delete();
        return redirect()->route('admin.market.discount.amazingSale')->with('swal-success', 'کد تخفیف شما با موفقیت حذف شد');

    }
}
