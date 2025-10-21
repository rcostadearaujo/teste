<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class ComplaintController extends Controller
{
    /**
     * Display the complaint form.
     */
    public function create()
    {
        return view('complaints.create');
    }

    /**
     * Store a new complaint.
     */
    public function store(Request $request)
    {
        // Validate the form data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'cpf' => 'nullable|string|max:14',
            'type' => 'required|in:reclamacao,sugestao,elogio,denuncia',
            'subject' => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'g-recaptcha-response' => 'required',
        ], [
            'name.required' => 'O nome é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Por favor, informe um e-mail válido.',
            'type.required' => 'Selecione o tipo de manifestação.',
            'subject.required' => 'O assunto é obrigatório.',
            'description.required' => 'A descrição é obrigatória.',
            'description.min' => 'A descrição deve ter no mínimo 20 caracteres.',
            'g-recaptcha-response.required' => 'Por favor, complete o reCAPTCHA.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Verify reCAPTCHA
        $recaptchaResponse = $request->input('g-recaptcha-response');
        $recaptchaSecret = config('services.recaptcha.secret_key');

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $recaptchaSecret,
            'response' => $recaptchaResponse,
            'remoteip' => $request->ip(),
        ]);

        $recaptchaResult = $response->json();

        if (!isset($recaptchaResult['success']) || !$recaptchaResult['success']) {
            return redirect()->back()
                ->withErrors(['recaptcha' => 'Falha na verificação do reCAPTCHA. Por favor, tente novamente.'])
                ->withInput();
        }

        // Create the complaint
        $complaint = Complaint::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'cpf' => $request->cpf,
            'type' => $request->type,
            'subject' => $request->subject,
            'description' => $request->description,
            'status' => 'pendente',
        ]);

        // Redirect to success page with protocol number
        return redirect()->route('complaints.success', ['protocol' => $complaint->protocol]);
    }

    /**
     * Display success page.
     */
    public function success($protocol)
    {
        $complaint = Complaint::where('protocol', $protocol)->firstOrFail();
        return view('complaints.success', compact('complaint'));
    }

    /**
     * Display complaint tracking page.
     */
    public function track()
    {
        return view('complaints.track');
    }

    /**
     * Search for a complaint by protocol.
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'protocol' => 'required|string',
            'email' => 'required|email',
        ], [
            'protocol.required' => 'O número do protocolo é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Por favor, informe um e-mail válido.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $complaint = Complaint::where('protocol', $request->protocol)
            ->where('email', $request->email)
            ->first();

        if (!$complaint) {
            return redirect()->back()
                ->withErrors(['protocol' => 'Protocolo não encontrado ou e-mail incorreto.'])
                ->withInput();
        }

        return view('complaints.show', compact('complaint'));
    }
}
