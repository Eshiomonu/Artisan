<div>
    <div>
        <h5 class="text-center">Total Stats</h5>
        <div class="d-flex gap-2 my-3 justify-content-center">
            <h6 class="status-num">Hired:</h6>
            <span style="background-color: #e4bc45 !important;" class="badge bg-warning" id="total_candidates">
                            <h6 id="total_hired" >
                                {{ number_format($data["total_hired"], 0)}}
                            </h6>
                        </span>
            <h6 class="status-num">Screened:</h6>
            <span style="background-color: #81d66a !important;" class="badge bg-warning" id="total_candidates">
                            <h6 id="total_screened">
                                {{ number_format($data["total_screened"], 0)}}
                            </h6>
                        </span>
            {{--                        <h6 class="status-num" >Applied: </h6>--}}
            {{--                        <span  style="background-color: #e05d88 !important;" class="badge bg-warning" id="total_candidates">--}}
            {{--                            <h6 id="total_applied">{{ number_format($total_applied, 0)}}</h6>--}}
            {{--                        </span>--}}
            <h6 class="status-num" >Interviewed:</h6>
            <span style="background-color: #616ce6 !important;" class="badge bg-warning" id="total_candidates">
                            <h6  id="total_interviewed">{{ number_format($data["total_interviewed"], 0)}}</h6>
                        </span>
            <h6 class="status-num">Rejected:</h6>
            <span   style="background-color: #e2af40 !important;" class="badge bg-warning" id="total_candidates">
                            <h6 id="total_rejected">{{ number_format($data["total_rejected"], 0)}}</h6>
                        </span>
            <h6 class="status-num">No Show:</h6>
            <span style="background-color: rgb(96, 234, 190) !important;" class="badge bg-warning" id="total_candidates">
                            <h6  id="total_no_show">{{ number_format($data["total_no_show"], 0)}}</h6>
                        </span>
        </div>
    </div>
    <hr />
    <h5 class="text-center">Today's Stats</h5>
    <div class="d-flex gap-2 my-3 justify-content-center">
        <h6 class="status-num">Hired:</h6>
        <span style="background-color: #e4bc45 !important;" class="badge bg-warning" id="total_candidates">
                        <h6  id="today_hired">
                            {{ number_format($data["today_hired"], 0)}}
                        </h6>
                    </span>
        <h6 class="status-num">Screened:</h6>
        <span style="background-color: #81d66a !important;" class="badge bg-warning" id="total_candidates">
                        <h6  id="today_screened">
                            {{ number_format($data["today_screened"], 0)}}
                        </h6>
                    </span>
        {{--                    <h6 class="status-num">Applied: </h6>--}}
        {{--                    <span style="background-color: #e05d88 !important;" class="badge bg-warning" id="total_candidates">--}}
        {{--                        <h6  id="today_applied">--}}
        {{--                            {{ number_format($today_applied, 0)}}--}}
        {{--                        </h6>--}}
        {{--                    </span>--}}
        <h6 class="status-num">Interviewed:</h6>
        <span style="background-color: #616ce6 !important;" class="badge bg-warning" id="total_candidates">
                        <h6  id="today_interviewed">
                            {{ number_format($data["today_interviewed"], 0)}}
                        </h6>
                    </span>
        <h6 class="status-num">Rejected:</h6>
        <span style="background-color: #e2af40 !important;" class="badge bg-warning" id="total_candidates">
                        <h6  id="today_rejected">
                            {{ number_format($data["today_rejected"], 0)}}
                        </h6></span>
        <h6 class="status-num">No Show:</h6>
        <span style="background-color: rgb(96, 234, 190) !important;" class="badge bg-warning" id="total_candidates">
                        <h6  id="today_no_show">
                            {{ number_format($data["today_no_show"], 0)}}
                        </h6>
                    </span>
    </div>
</div>
