<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomisationForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomizationFormController extends Controller
{
    public function getFormJson($id)
    {
        $json = CustomisationForm::select('json')->findOrFail($id);
        return response()->json($json);
    }

    public function updateJsonForm(Request $request, $id)
    {
        $data = $request->input('data');
        $form = CustomisationForm::findOrFail($id);
        $form->update(['json' => $data]);

        return response()->json(['message' => 'The customization form was updated!']);
    }
}
