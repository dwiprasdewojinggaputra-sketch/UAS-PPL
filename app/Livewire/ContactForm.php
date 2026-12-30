<?php

namespace App\Livewire;

use App\Models\ContactMessage;
use Livewire\Component;

class ContactForm extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $subject = '';
    public string $message = '';

    public bool $isSubmitted = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|min:4|max:150',
            'message' => 'required|min:10|max:2000',
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subject.required' => 'Subjek pesan wajib dipilih atau diisi.',
            'subject.min' => 'Subjek minimal 4 karakter.',
            'message.required' => 'Isi pesan tidak boleh kosong.',
            'message.min' => 'Pesan minimal 10 karakter agar dapat dipahami dengan baik.',
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        ContactMessage::create($validated);

        $this->reset(['name', 'email', 'phone', 'subject', 'message']);
        $this->isSubmitted = true;

        session()->flash('success', 'Terima kasih! Pesan Anda telah berhasil terkirim. Tim konselor akademik Dilesin Academy akan segera menghubungi Anda.');
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
