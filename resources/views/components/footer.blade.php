<footer class="no-print">
	<div>
		<h1>Voor de registratie van uw vaccinatie</h1>

		<nav>
	      <ul>
	        <li><a href="{{ route('privacy') }}">Privacyverklaring</a></li>
	      </ul>
	    </nav>

	    <div class="meta">
			<p>
		        {{ __('Version')}}
		        {{ App\Http\Kernel::applicationVersion() }}
		    </p>
		</div>
	</div>
</footer>
