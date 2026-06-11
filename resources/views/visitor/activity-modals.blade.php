@foreach($activities as $index => $item)
<div class="modal fade" id="activityModal{{ $index }}" tabindex="-1">

  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
       style="max-width:420px;width:calc(100% - 48px);">

    <div class="modal-content position-relative rounded-4">

      <button class="btn-close modal-close-btn"
              data-bs-dismiss="modal"></button>

      <div class="modal-header border-0">
        <h5 class="fw-bold" style="color:#36AFB2;">
          {{ $item['title'] }}
        </h5>
      </div>

      <div class="modal-body">
        <p style="line-height:1.8;text-align:justify;">
          {{ $item['content']['intro'] }}
        </p>

        @foreach($item['content']['sections'] as $sec)
          <p class="fw-semibold" style="color:#36AFB2;">
            {{ $sec['heading'] }}
          </p>
          <ul>
            @foreach($sec['bullets'] as $b)
              <li>{{ $b }}</li>
            @endforeach
          </ul>
        @endforeach
      </div>

    </div>
  </div>
</div>
@endforeach




<style>
    .activity-scroll {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}
.activity-scroll::-webkit-scrollbar { display:none }

.activity-card {
  width:300px;
  height:350px;
  display:flex;
  flex-direction:column;
}

.card-body-flex {
  flex:1;
  display:flex;
  flex-direction:column;
}

.activity-more-btn {
  background:#fff;
  color:#36AFB2;
  font-weight:600;
  border-radius:12px;
}

.modal {
  position: fixed;
  inset: 0;
  z-index: 1060;
}

.modal-content {
  background:#fff;
  border-radius:16px;
}

.modal-backdrop {
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.4);
}

.modal-close-btn {
  position:absolute;
  top:14px;
  right:14px;
  background:#fff;
  border-radius:50%;
  z-index:1070;
}

</style>