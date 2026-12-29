@extends('layouts.map')

@section('content')
<main class="container-xl map-page py-4 py-lg-5">
    <div class="map-page-heading"><div><span class="map-eyebrow"><span class="map-live-dot"></span> EMERGENCY RESOURCES · BANGLADESH</span><h1>Shelter locator</h1><p>Find designated cyclone, flood, and emergency shelters by district or area. Open a location in OpenStreetMap or Google Maps.</p></div></div>
    <section class="map-card p-3 p-lg-4" aria-label="Emergency shelters">
        @if(session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
        <div class="row g-3 align-items-end mb-3"><div class="col-md-8"><label for="shelter-search" class="form-label fw-semibold">Search by district or area</label><input id="shelter-search" class="form-control" type="search" placeholder="Try Cox’s Bazar, Khulna or an area name" autocomplete="off"></div><div class="col-md-4 text-md-end"><span id="shelter-count" class="text-muted small" aria-live="polite"></span></div></div>
        <div id="shelter-list" class="row g-3"></div><p id="shelter-empty" class="text-center text-muted py-4 mb-0" hidden>No shelters match that search.</p>
        <p class="small text-muted border-top pt-3 mt-3 mb-0">Contact details and coordinates are shown when available. Confirm availability with local authorities during an emergency.</p>
    </section>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const starterShelters = [
        {name:'Cyclone Shelter — Kutubdia',type:'Cyclone shelter',district:'Cox’s Bazar',area:'Kutubdia',address:'Kutubdia Upazila, Cox’s Bazar, Bangladesh',lat:21.816,lon:91.858},
        {name:'Cyclone Shelter — Maheshkhali',type:'Cyclone shelter',district:'Cox’s Bazar',area:'Maheshkhali',address:'Maheshkhali Upazila, Cox’s Bazar, Bangladesh',lat:21.566,lon:91.966},
        {name:'Multipurpose Cyclone Shelter — Dacope',type:'Cyclone shelter',district:'Khulna',area:'Dacope',address:'Dacope Upazila, Khulna, Bangladesh',lat:22.572,lon:89.511},
        {name:'Flood Shelter — Sirajganj Sadar',type:'Flood shelter',district:'Sirajganj',area:'Sirajganj Sadar',address:'Sirajganj Sadar Upazila, Bangladesh',lat:24.453,lon:89.700},
        {name:'Cyclone Shelter — Patharghata',type:'Cyclone shelter',district:'Barguna',area:'Patharghata',address:'Patharghata Upazila, Barguna, Bangladesh',lat:22.025,lon:89.973},
        {name:'Emergency Shelter — Char Fasson',type:'Emergency shelter',district:'Bhola',area:'Char Fasson',address:'Char Fasson Upazila, Bhola, Bangladesh',lat:22.189,lon:90.716}
    ];
    const shelters = {!! json_encode($shelters->map(fn ($s) => ['id'=>$s->id,'name'=>$s->name,'type'=>$s->type,'district'=>$s->district,'area'=>$s->area,'address'=>$s->address,'lat'=>$s->latitude,'lon'=>$s->longitude,'capacity'=>$s->maximum_capacity,'occupied'=>$s->occupied_spaces,'updated'=>$s->occupancy_updated_at?->format('M j, Y g:i A'),'hours'=>$s->opening_hours,'contact'=>$s->contact_details,'status'=>$s->operational_status,'facilities'=>['Drinking water'=>$s->drinking_water,'Electricity'=>$s->electricity,'Sanitation'=>$s->sanitation,'First aid'=>$s->first_aid,'Medical support'=>$s->medical_support,'Accessibility'=>$s->accessibility]])) !!};
    if (!shelters.length) shelters.push(...starterShelters.map(s => ({...s, capacity:null, occupied:null, updated:null, hours:null, contact:null, status:'Unknown', facilities:{'Drinking water':false, Electricity:false, Sanitation:false, 'First aid':false, 'Medical support':false, Accessibility:false}})));
    const search = document.getElementById('shelter-search'), list = document.getElementById('shelter-list');
    const count = document.getElementById('shelter-count'), empty = document.getElementById('shelter-empty');
    function render() {
        const term = search.value.trim().toLocaleLowerCase();
        const matches = shelters.filter(s => `${s.name} ${s.type} ${s.district} ${s.area} ${s.address}`.toLocaleLowerCase().includes(term));
        list.replaceChildren();
        matches.forEach(s => {
            const col = document.createElement('div'); col.className = 'col-md-6 col-xl-4';
            const card = document.createElement('article'); card.className = 'h-100 border rounded-3 p-3 bg-white';
            const title = document.createElement('h2'); title.className = 'h5'; title.textContent = s.name;
            const type = document.createElement('span'); type.className = 'badge text-bg-success mb-2'; type.textContent = s.type;
            const details = document.createElement('p'); details.className = 'small text-muted mb-2'; details.textContent = `${s.district} District · ${s.area}\n${s.address}${s.lat != null && s.lon != null ? `\nCoordinates: ${s.lat}, ${s.lon}` : ''}`;
            const facilityList = document.createElement('ul'); facilityList.className = 'small ps-3 mb-3';
            Object.entries(s.facilities).forEach(([label, available]) => { const li=document.createElement('li'); li.textContent=`${label}: ${available ? 'Available' : 'Not listed'}`; facilityList.append(li); });
            const capacity=document.createElement('p'); capacity.className='small fw-semibold mb-2';
            capacity.textContent=s.capacity == null ? 'Capacity: Not recorded' : `Capacity: ${s.capacity} total · ${s.occupied} occupied · ${Math.max(0,s.capacity-s.occupied)} available${s.updated ? ` · Updated ${s.updated}` : ''}`;
            const operations=document.createElement('p'); operations.className='small mb-2'; operations.textContent=`Status: ${s.status || 'Unknown'} · Hours: ${s.hours || 'Not provided'} · Contact: ${s.contact || 'Not provided'}`;
            const links = document.createElement('div'); links.className = 'd-flex gap-2 flex-wrap';
            [[`https://www.openstreetmap.org/?mlat=${s.lat}&mlon=${s.lon}#map=15/${s.lat}/${s.lon}`,'OpenStreetMap'],[`https://www.google.com/maps/search/?api=1&query=${s.lat},${s.lon}`,'Google Maps']].forEach(([url,label]) => { const a = document.createElement('a'); a.href=url; a.target='_blank'; a.rel='noopener noreferrer'; a.className='btn btn-sm btn-outline-success'; a.textContent=label; links.append(a); });
            card.append(title,type,details,operations,capacity,facilityList,links);
            @if($canUpdate)
            if (s.id) {
                const form=document.createElement('form'); form.method='POST'; form.action=`/shelters/${s.id}`; form.className='border-top mt-3 pt-3';
                form.innerHTML=`<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="PATCH">`;
                const heading=document.createElement('strong'); heading.className='small d-block mb-2'; heading.textContent='Update facilities'; form.append(heading);
                [['opening_hours','Opening hours',s.hours || ''],['contact_details','Contact details',s.contact || '']].forEach(([key,label,value])=>{const wrap=document.createElement('label');wrap.className='form-label small me-2';wrap.textContent=label;const input=document.createElement('input');input.type='text';input.name=key;input.value=value;input.maxLength=255;input.className='form-control form-control-sm';wrap.append(input);form.append(wrap);});
                const statusLabel=document.createElement('label');statusLabel.className='form-label small d-block';statusLabel.textContent='Operational status';const statusSelect=document.createElement('select');statusSelect.name='operational_status';statusSelect.className='form-select form-select-sm';['Open','Limited','Closed','Unknown','Demo only'].forEach(value=>{const option=document.createElement('option');option.value=value;option.textContent=value;option.selected=(s.status||'Unknown')===value;statusSelect.append(option);});statusLabel.append(statusSelect);form.append(statusLabel);
                [['maximum_capacity','Maximum capacity',s.capacity ?? 0],['occupied_spaces','Occupied spaces',s.occupied ?? 0]].forEach(([key,label,value])=>{const wrap=document.createElement('label');wrap.className='form-label small me-2';wrap.textContent=label;const input=document.createElement('input');input.type='number';input.min='0';input.name=key;input.value=value;input.required=true;input.className='form-control form-control-sm';wrap.append(input);form.append(wrap);});
                Object.entries(s.facilities).forEach(([label,available])=>{ const key={'Drinking water':'drinking_water','Electricity':'electricity','Sanitation':'sanitation','First aid':'first_aid','Medical support':'medical_support','Accessibility':'accessibility'}[label]; const wrap=document.createElement('label'); wrap.className='form-check form-check-inline small'; const input=document.createElement('input'); input.className='form-check-input'; input.type='checkbox'; input.name=key; input.value='1'; input.checked=available; wrap.append(input,document.createTextNode(label)); form.append(wrap); });
                const button=document.createElement('button'); button.type='submit'; button.className='btn btn-sm btn-success mt-2'; button.textContent='Save facilities'; form.append(button); card.append(form);
            }
            @endif
            col.append(card); list.append(col);
        });
        count.textContent = `${matches.length} shelter${matches.length === 1 ? '' : 's'}`; empty.hidden = matches.length !== 0;
    }
    search.addEventListener('input', render); render();
});
</script>
@endpush
