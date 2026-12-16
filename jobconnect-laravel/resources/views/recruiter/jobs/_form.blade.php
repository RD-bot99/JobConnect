@php
  $isEdit = isset($job) && $job->exists;
@endphp

<label>
  Titre du poste
  <input
    name="title"
    type="text"
    required
    value="{{ old('title', $isEdit ? $job->title : '') }}"
    placeholder="Ex. Développeur web junior"
  />
  @error('title')
    <small class="field-error">{{ $message }}</small>
  @enderror
</label>

<div class="form-row">
  <label>
    Ville
    <input
      name="city"
      type="text"
      required
      value="{{ old('city', $isEdit ? $job->city : '') }}"
      placeholder="Marrakech"
    />
    @error('city')
      <small class="field-error">{{ $message }}</small>
    @enderror
  </label>

  <label>
    Type de contrat
    <select name="contract_type" required>
      @foreach (['CDI', 'CDD', 'Stage'] as $type)
        <option value="{{ $type }}" @selected(old('contract_type', $isEdit ? $job->contract_type : 'CDI') === $type)>
          {{ $type }}
        </option>
      @endforeach
    </select>
    @error('contract_type')
      <small class="field-error">{{ $message }}</small>
    @enderror
  </label>
</div>

<label>
  Rémunération
  <input
    name="salary"
    type="text"
    value="{{ old('salary', $isEdit ? $job->salary : '') }}"
    placeholder="Ex. 6 000 – 8 000 MAD"
  />
  @error('salary')
    <small class="field-error">{{ $message }}</small>
  @enderror
</label>

<label>
  Description du poste
  <textarea
    name="description"
    rows="5"
    required
    placeholder="Présentez la mission, le contexte et l'équipe..."
  >{{ old('description', $isEdit ? $job->description : '') }}</textarea>
  @error('description')
    <small class="field-error">{{ $message }}</small>
  @enderror
</label>

<label>
  Profil recherché et compétences
  <textarea
    name="requirements"
    rows="5"
    required
    placeholder="Décrivez les compétences et expériences attendues..."
  >{{ old('requirements', $isEdit ? $job->requirements : '') }}</textarea>
  @error('requirements')
    <small class="field-error">{{ $message }}</small>
  @enderror
</label>

<div class="form-row">
  <label>
    Date de publication
    <input
      name="publication_date"
      type="date"
      required
      value="{{ old('publication_date', $isEdit ? $job->publication_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
    />
    @error('publication_date')
      <small class="field-error">{{ $message }}</small>
    @enderror
  </label>

  <label>
    Date limite
    <input
      name="deadline"
      type="date"
      required
      value="{{ old('deadline', $isEdit ? $job->deadline->format('Y-m-d') : '') }}"
    />
    @error('deadline')
      <small class="field-error">{{ $message }}</small>
    @enderror
  </label>
</div>
