<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactAdminController extends Controller
{
    public function indexAdmin()
    {
        $contacts = Contact::latest()->get();
        return view('adminpage.components.pesanUser.kontak', [
            'contacts' => $contacts
        ]);
    }

    public function detailPesan(Contact $contact)
    {
        $contact = Contact::findOrFail($contact->id);
        return view('adminpage.components.pesanUser.detailKontak', [
            'contact' => $contact
        ]);
    }
}
