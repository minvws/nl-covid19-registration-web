<footer class="no-print">
	<div>
        @if(config('app.mode') === 'ZKVI')
            <h1>
                {{ rand(0, 1) ? 'Ziekenhuizen' : 'Zwoele' }}
                {{ rand(0, 1) ? 'Kunnen' : 'Katten' }}
                {{ rand(0, 1) ? 'Vaccinaties' : 'Voor' }}
                {{ rand(0, 1) ? 'Invoeren' : 'Injecties' }}
            </h1>
        @else
            <h1>Voor de registratie van uw vaccinatie</h1>
        @endif

        @if(config('app.mode') !== 'ZKVI')
        <nav>
	      <ul>
	        <li><a href="{{ route('privacy') }}">Privacyverklaring</a></li>
	      </ul>
	    </nav>
        @endif

	    <div class="meta">
			<p>
		        {{ __('Version')}}
		        {{ App\Http\Kernel::applicationVersion() }}
		    </p>
		</div>
	</div>
</footer>
