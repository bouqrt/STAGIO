<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidatureController extends Controller
{
    // Store a new student application.
    public function store(Request $request, $id)
    {
        $request->validate([
            'cv' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $offre = Offre::where('is_published', true)->findOrFail($id);

        $alreadyApplied = Candidature::where('user_id', auth()->id())
            ->where('offre_id', $offre->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'Vous avez déjà postulé à cette offre.');
        }

        $cvPath = $request->file('cv')->store('cvs', 'local');
        abort_unless($cvPath, 500, 'Unable to store the CV.');

        try {
            Candidature::create([
                'user_id'=>auth()->id(), 'offre_id'=>$offre->id, 'cv'=>$cvPath, 'status'=>'pending',
            ]);
        } catch (\Throwable $error) {
            Storage::disk('local')->delete($cvPath);
            if ($error instanceof \Illuminate\Database\UniqueConstraintViolationException) {
                return back()->with('error','Vous avez déjà postulé.');
            }
            throw $error;
        }
        return back()->with('success','Candidature envoyée.');
    }

    private function visible()
    {
        $user = auth()->user();
        return $user->role === 'student' ? $user->candidatures() :
            Candidature::whereHas('offre', fn ($q)=>$q->where('entreprise_id',$user->entreprise?->id));
    }

    public function index(Request $request)
    {
        $request->validate(['q'=>'nullable|string|max:100', 'status'=>'nullable|in:accepted,pending,refused']);
        $company = $request->user()->role === 'entreprise';
        $query = $this->visible()->with(['offre.entreprise','user']);
        if ($request->filled('status')) {
            $query->where('status',$request->status);
        }
        if ($request->filled('q')) {
            $term = '%'.$request->q.'%';
            $query->where(fn ($q)=>$q->whereHas('offre',fn ($o)=>$o->where('title','like',$term))
                ->orWhereHas($company?'user':'offre.entreprise',fn ($u)=>$u->where('name','like',$term)));
        }
        $candidatures = $query->latest()->orderByDesc('id')->paginate(10)->withQueryString();
        return view('applications',compact('candidatures','company'));
    }

    public function showCv($id)
    {
        $path = $this->visible()->findOrFail($id)->cv;
        abort_unless($path && str_starts_with($path,'cvs/') && !str_contains($path,'..'),404);
        $disk = Storage::disk('local');
        if (!$disk->exists($path)) {
            $disk = Storage::disk('public');
            abort_unless($disk->exists($path),404);
        }
        return $disk->download($path, 'CV.'.pathinfo($path,PATHINFO_EXTENSION), [
            'Cache-Control'=>'private, no-store', 'X-Content-Type-Options'=>'nosniff',
        ]);
    }

    private function decide($id, string $status)
    {
        $item = $this->visible()->findOrFail($id);
        $changed = Candidature::whereKey($item)->where('status','pending')->update(['status'=>$status]);
        return $changed ? back()->with('success','Décision enregistrée.') :
            back()->with('error','Une décision a déjà été enregistrée.');
    }

    public function accept($id)
    {
        return $this->decide($id,'accepted');
    }

    public function refuse($id)
    {
        return $this->decide($id,'refused');
    }
}
