<style>

    .package{
        margin: 1rem .5rem;
        font-weight: bolder;
        font-size: 1.5rem;
    }
    @media only screen and (max-width: 600px) {
        .package{
            text-align: center;
        }
    }
</style>
<div class="package">
    @if(\Illuminate\Support\Facades\Auth::user()->package !== "")
        <span>Package: </span>
        <span>{{\Illuminate\Support\Facades\Auth::user()->package}} </span>
    @endif
</div>
