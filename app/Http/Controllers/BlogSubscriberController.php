<?php

namespace App\Http\Controllers;

use App\Models\BlogSubscriber;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlogSubscriberController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'blog_post_id' => 'required|integer|min:1',
                'whatsapp' => [
                    'required',
                    'string',
                    'regex:/^27\d{9}$/', // Validação para ES: 27 + 9 dígitos
                    Rule::unique('blog_subscribers')->where(function ($query) use ($request) {
                        return $query->where('blog_post_id', $request->blog_post_id);
                    }),
                ],
                'email' => [
                    'required',
                    'email',
                    Rule::unique('blog_subscribers')->where(function ($query) use ($request) {
                        return $query->where('blog_post_id', $request->blog_post_id);
                    }),
                ],
            ], [
                'whatsapp.required' => 'O número do WhatsApp é obrigatório.',
                'whatsapp.regex' => 'Digite um número válido do ES: 27 + 9 dígitos.',
                'whatsapp.unique' => 'Este WhatsApp já está cadastrado para receber atualizações deste post.',
                'email.required' => 'O e-mail é obrigatório.',
                'email.email' => 'Digite um e-mail válido.',
                'email.unique' => 'Este e-mail já está cadastrado para receber atualizações deste post.',
                'blog_post_id.required' => 'Post não identificado.',
                'blog_post_id.exists' => 'Post não encontrado.',
            ]);

            $subscriber = BlogSubscriber::create([
                'blog_post_id' => $validated['blog_post_id'],
                'whatsapp' => $validated['whatsapp'],
                'email' => $validated['email'],
                'post_title' => 'Newsletter Geral Ponto Sky',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Obrigado! Você passará a receber atualizações diretamente no seu WhatsApp.'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Dados inválidos'
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor. Tente novamente.'
            ], 500);
        }
    }
}