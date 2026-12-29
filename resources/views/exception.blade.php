<style>
    .error-line{
         border-top: 2px var(--la-surface, #ffffff) solid;
         padding: 10px 0px 10px 10px;
         background-color: var(--la-surface-subtle, #f1f5f9);
         color: var(--la-text, #1e293b);
    }
    .list-group-name-value{
        width:100%;
        flex-wrap: wrap;
    }
    .list-group-name-value .list-group-item{
        border:none;
    }

    .list-group-name-value dt.list-group-item.name{
        width:200px;
    }
    .list-group-name-value dd.list-group-item.value{
        width: calc(100% - 200px);
    }

    .table.allow-wrap tr td{
        white-space:unset;

    }

</style>
<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title"><i class="icon-info"></i>{{ trans('lavero-admin-reporter::reporter.request_details') }}</h3>

        <div class="card-tools">
            <a href="{{ route('exceptions.index') }}" class="btn btn-sm btn-primary"><i class="icon-list"></i>&nbsp;{{ trans('admin.list') }}</a>
        </div>
    </div>

    <!-- /.card-header -->
    <div class="card-body">
        <!-- See dist/js/pages/dashboard.js to activate the todoList plugin -->

        <div class="accordion" id="accordion" role="tablist" aria-multiselectable="true">
            <div class="accordion-item">
                <div class="accordion-header" role="tab" id="headingOne">
                    <a class="accordion-button show" data-bs-toggle="collapse" data-bs-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <i class="icon-paper-plane">&nbsp;&nbsp;</i><strong>{{ trans('lavero-admin-reporter::reporter.request') }}</strong>
                    </a>
                </div>
                <div id="collapseOne" class="accordion-body collapsed collapse show" role="tabpanel" aria-labelledby="headingOne">

                    <dl class="list-group list-group-horizontal list-group-name-value">
                        @if($exception->method)
                            <dt class="list-group-item name">{{ trans('lavero-admin-reporter::reporter.method') }}</dt>
                            <dd class="list-group-item value">{{ $exception->method }}</dd>
                        @endif

                        @if($exception->path)
                            <dt class="list-group-item name">{{ trans('lavero-admin-reporter::reporter.url') }}</dt>
                            <dd class="list-group-item value">{{ $exception->path }}</dd>
                        @endif

                        @if($exception->query)
                            <dt class="list-group-item name">{{ trans('lavero-admin-reporter::reporter.query') }}</dt>
                            <dd class="list-group-item value">{{ $exception->query }}</dd>
                        @endif

                        @if($exception->body)
                            <dt class="list-group-item name">{{ trans('lavero-admin-reporter::reporter.body') }}</dt>
                            <dd class="list-group-item value">{{ $exception->body }}</dd>
                        @endif
                    </dl>

                    <hr>

                    <dl class="list-group list-group-horizontal list-group-name-value">
                        <dt class="list-group-item name">{{ trans('lavero-admin-reporter::reporter.time') }}</dt>
                        <dd class="list-group-item value">{{ $exception->created_at }}</dd>
                        <dt class="list-group-item name">{{ trans('lavero-admin-reporter::reporter.client_ip') }}</dt>
                        <dd class="list-group-item value">{{ $exception->ip }}</dd>
                    </dl>

                </div>
            </div>
            <div class="accordion-item">
                <div class="accordion-header" role="tab" id="headingOne">
                    <a class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion" href="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                        <i class="icon-server">&nbsp;&nbsp;</i><strong>{{ trans('lavero-admin-reporter::reporter.headers') }}</strong>
                    </a>
                </div>

                <div id="collapseTwo" class="accordion-body collapse" role="tabpanel" aria-labelledby="headingTwo">
                    <dl class="list-group list-group-horizontal list-group-name-value">
                        @foreach((is_array($headers) ? $headers : []) as $name => $values)
                            <dt class="list-group-item name">{{ $name }}</dt>
                            @foreach((is_array($values) ? $values : [$values]) as $value)
                                <dd class="list-group-item value">{{ is_scalar($value) || $value === null ? $value : json_encode($value, JSON_UNESCAPED_UNICODE) }}</dd>
                            @endforeach
                        @endforeach
                    </dl>
                </div>
            </div>
             <div class="accordion-item">
                <div class="accordion-header" role="tab" id="headingThree">
                    <a class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-parent="#accordion" href="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                        <i class="icon-database">&nbsp;&nbsp;</i><strong>{{ trans('lavero-admin-reporter::reporter.cookies') }}</strong>
                    </a>
                </div>
                <div id="collapseThree" class="accordion-body collapse" role="tabpanel" aria-labelledby="headingThree">

                    <dl class="list-group list-group-horizontal list-group-name-value">
                        @foreach((is_array($cookies) ? $cookies : []) as $name => $value)
                            <dt class="list-group-item name">{{ $name }}</dt>
                            <dd class="list-group-item value">{{ is_scalar($value) || $value === null ? $value : json_encode($value, JSON_UNESCAPED_UNICODE) }}</dd>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>

    </div>
</div>


<div class="card card-primary mt-4">
    <div class="card-header">
        <h3 class="card-title"><i class="icon-file-code"></i>{{ trans('lavero-admin-reporter::reporter.trace') }}</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <div class="browser-window">

            @if ($exception->code || $exception->message)
                <div class="table-responsive">
                <table class="table allow-wrap args mb-0">
                    <tbody>
                    <tr>

                        <td style="width: 40px;">&nbsp;</td>
                        <td class="name"><strong>{{ trans('lavero-admin-reporter::reporter.exception') }}</strong></td>
                        <td class="value"><code class="la-code">{{ $exception->type }}</code></td>
                    </tr>
                    <tr>
                        @if ($exception->code)
                            <td style="width: 40px;">&nbsp;</td>
                            <td class="name"><strong>{{ trans('lavero-admin-reporter::reporter.code') }}</strong></td>
                            <td class="value">{{ $exception->code }}</td>
                        @endif

                        @if ($exception->message)
                            <td style="width: 40px;">&nbsp;</td>
                            <td class="name"><strong>{{ trans('lavero-admin-reporter::reporter.message') }}</strong></td>
                            <td class="value"><strong><em>{{ $exception->message }}</em></strong></td>
                        @endif
                    </tr>
                    </tbody>
                </table>
                </div>
            @endif

            @foreach($frames as $index => $frame)
                <div data-bs-toggle="collapse" data-bs-target="#frame-{{ $index }}" class="error-line">
                    <i class="icon-info" style="color: #4c748c;"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                    <a href="javascript:void(0);">{{ str_replace(base_path() . '/', '', $frame->file()) }}</a>
                    {{ trans('lavero-admin-reporter::reporter.in') }} <a href="javascript:void(0);">{{ $frame->method() }}</a> {{ trans('lavero-admin-reporter::reporter.at_line') }} <span class="badge bg-secondary">{{ $frame->line() }}</span>
                </div>
                <div class="window-content collapse {{ $index == 0 ? 'in' : '' }}" id="frame-{{ $index }}">
                    <pre data-start="{!! $frame->getCodeBlock()->getStartLine() !!}" data-line="{!! $frame->line()-$frame->getCodeBlock()->getStartLine()+1  !!} " class="language-php line-numbers"><code>{!! $frame->getCodeBlock()->output() !!}</code></pre>
                    <div class="table-responsive">
                    <table class="table allow-wrap args mt-2 mb-0">
                        <tbody>
                        @foreach((is_array($frame->args()) ? $frame->args() : []) as $name => $val)
                            <tr>
                                <td style="width: 40px;">&nbsp;</td>
                                <td class="name"><strong>{{ $name }}</strong></td>
                                <td class="value">{{ is_scalar($val) || $val === null ? $val : json_encode($val, JSON_UNESCAPED_UNICODE) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>

            @endforeach
        </div>

    </div>
</div>

