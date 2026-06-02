@props([
    'tableOptions' => [], // <table> tag options like, id, class etc.
    'tableRowOptions' => [], // <tbody><tr> tag options like, id, class etc.
    'columns' => [],      // Mixed format: ['attribute' => 'title', or ['attribute' => 'attr', 'title' => 'Title', 'content' => function($value, $row) { ... }, 'header' => function($title, $col) { ... }, 'attributes' => ['class' => 'text-bold']]]
    'data' => collect(),  // Collection of data items
    'actions' => [],      // Array of actions, simple (e.g., ['edit', 'delete']) or advanced format
    'actionsDropdown' => true, // When false, renders actions as direct buttons instead of a dropdown
])

@php
// Example usage:
//    <x-table-component
//        :columns="[
//            'name' => 'Name',
//            [
//                'attribute' => 'currency',
//                'title' => 'Currency',
//                'attributes' => [
//                    'th' => ['class' => 'text-uppercase'],
//                    'td' => ['class' => 'text-muted', 'style' => 'width: 150px;']
//                ],
//                'header' => function($title, $col) {
//                    return $title . ' <i class="fa fa-star text--yellow" />';
//                }
//            ],
//            ['attribute' => 'rate', 'title' => 'Rate', 'content' => fn($value, $row) => number_format($value, 2)]
//        ]"
//        :data="$data"
//        :actions="[
//            'view',  // Simple format, uses default CRUD 'view', 'edit' or 'delete' action.
//            ['label' => 'Custom Action', 'icon' => 'la la-star', 'route' => fn($item) => route('admin.crypto.brokers.index', $item->id), 'attributes' => ['class' => 'text-primary']],
//            ['raw' => fn($item) => 'test']
//        ]"
//    />

        // Define default CRUD actions
        $currentRoute = request()->route()->getName();

        // Split the current route into parts and remove the last part if it is 'index'
        $routeParts = explode('.', $currentRoute);
        if (end($routeParts) === 'index') {
            array_pop($routeParts); // Remove 'index'
        }
        $baseRoute = implode('.', $routeParts); // Join back the remaining parts

        $defaultActions = [
            'view' => [
                'label' => 'View',
                'icon' => 'la la-eye',
                'route' => fn($item) => route($baseRoute . '.view', $item->id),
                'attributes' => []
            ],
            'edit' => [
                'label' => 'Edit',
                'icon' => 'la la-pencil-alt',
                'route' => fn($item) => route($baseRoute . '.edit', $item->id),
                'attributes' => []
            ],
            'delete' => fn($item) => [
                'label' => 'Delete',
                'icon' => 'la la-trash',
                'route' => 'javascript:;',
                'attributes' => ['class' => 'text-danger confirmationBtn', 'data-question' => 'Are you sure you want to delete item "'.$item->name.'"?', 'data-action' => route($baseRoute . '.delete', $item->id)]
            ]
        ];

        // Resolve actions array, merging default actions with any custom user-defined actions or disabling if needed
        $resolvedActions = collect($actions)->map(function($action) use ($defaultActions) {
            // If the action is specified by key only (e.g., 'edit'), use the default with optional overrides
            if (is_string($action)) {
                return $defaultActions[$action] ?? null;
            }
            // If the action is an array, merge it with any default settings (label, icon, etc.) while allowing custom overrides
            if (is_array($action) && isset($action['type'])) {
                $type = $action['type'];
                return array_merge($defaultActions[$type] ?? [], $action);
            }
            return $action;  // Custom action without default reference
        })->filter()->values();  // Remove any disabled actions by filtering out nulls

        $defaultTableOptions = ['class' => 'table--light style--two table bg-white'];

        if(isset($tableOptions['class'])) {
            $tableOptions['class'] .= ' '.$defaultTableOptions['class'];
        } else {
            $tableOptions['class'] = $defaultTableOptions['class'];
        }
@endphp

<div class="table-responsive--md table-responsive">
    <table {!! $attributes->merge($tableOptions)->toHtml() !!}>
        <thead>
        <tr>
            @foreach($columns as $key => $column)
                @php
                    $isSimpleFormat = is_string($key) && is_string($column);
                    $attribute = $isSimpleFormat ? $key : ($column['attribute'] ?? null);
                    $title = $isSimpleFormat ? $column : ($column['title'] ?? $attribute);
                    $headerAttributes = $isSimpleFormat ? ['class' => 'text-start'] : ($column['attributes']['th'] ?? ['class' => 'text-start']);
                @endphp
                <th {!! $attributes->merge($headerAttributes)->toHtml() !!}>
                    @if(!$isSimpleFormat && isset($column['header']) && is_callable($column['header']))
                        {!! $column['header']($title, $column) !!}
                    @else
                        @lang($title)
                    @endif

                </th>
            @endforeach
            @if($resolvedActions->isNotEmpty())
                <th>@lang('Action')</th>
            @endif
        </tr>
        </thead>
        <tbody>
        @forelse($data as $item)
            @php
            $tableRowOptionsParsed = $tableRowOptions;
            if( is_callable($tableRowOptions) ) {
                $tableRowOptionsParsed = $tableRowOptions($item);
            }
            @endphp

            <tr {!! $attributes->merge($tableRowOptionsParsed)->toHtml() !!}>
                @foreach($columns as $key => $column)
                    @php
                        $isSimpleFormat = is_string($key) && is_string($column);
                        $attribute = $isSimpleFormat ? $key : ($column['attribute'] ?? null);
                        $value = $item->{$attribute};
                        $cellAttributes = $isSimpleFormat ? ['class'=>'text-start'] : ($column['attributes']['td'] ?? ['class'=>'text-start']);
                    @endphp
                    <td {!! $attributes->merge($cellAttributes)->toHtml() !!}>
                        @if(!$isSimpleFormat && isset($column['content']) && is_callable($column['content']))
                            {!! $column['content']($value, $item) !!}
                        @else
                            {{ $value }}
                        @endif
                    </td>
                @endforeach
                @if($resolvedActions->isNotEmpty())
                    <td>
                        @if($actionsDropdown)
                            <button aria-expanded="false" class="btn btn-sm btn-outline--primary" data-bs-toggle="dropdown" type="button">
                                <i class="las la-ellipsis-v"></i>@lang('Action')
                            </button>
                            <div class="dropdown-menu">
                                @foreach($resolvedActions as $actionItem)
                                    @php
                                    $action = $actionItem;
                                    if(is_callable($actionItem)) {
                                        $action = $actionItem($item);
                                    }
                                    @endphp

                                    @if(isset($action['raw']) && is_callable($action['raw']))
                                        {!! $action['raw']($item) !!}
                                    @else
                                        @php
                                        $attrs = $action['attributes'] ?? [];

                                        if(isset($attrs['class'])) {
                                            $attrs['class'] .= ' dropdown-item';
                                        } else {
                                            $attrs['class'] = 'dropdown-item';
                                        }

                                        $route = $action['route'];
                                        if( is_callable($route) ) {
                                            $route = $route($item);
                                        }

                                        if( isset($action['visible']) )
                                        {
                                            $visible = $action['visible'];

                                            if( is_callable($visible) ) {
                                                $visible = $visible($item);
                                            }

                                            if( $visible === false ) {
                                                 continue;
                                            }
                                        }
                                        @endphp

                                        <a href="{!! $route !!}" {!! $attributes->merge($attrs)->toHtml() !!}>
                                            <i class="{{ $action['icon'] }}"></i> @lang($action['label'])
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            @foreach($resolvedActions as $actionItem)
                                @php
                                $action = $actionItem;
                                if(is_callable($actionItem)) {
                                    $action = $actionItem($item);
                                }
                                @endphp

                                @if(isset($action['raw']) && is_callable($action['raw']))
                                    {!! $action['raw']($item) !!}
                                @else
                                    @php
                                    $attrs = $action['attributes'] ?? [];
                                    if(isset($attrs['class'])) {
                                        $attrs['class'] .= ' btn btn-sm btn-outline--primary';
                                    } else {
                                        $attrs['class'] = 'btn btn-sm btn-outline--primary';
                                    }
                                    $route = $action['route'];
                                    if( is_callable($route) ) {
                                        $route = $route($item);
                                    }
                                    $isVisible = true;
                                    if( isset($action['visible']) ) {
                                        $visible = $action['visible'];
                                        if( is_callable($visible) ) {
                                            $visible = $visible($item);
                                        }
                                        if( $visible === false ) {
                                            $isVisible = false;
                                        }
                                    }
                                    @endphp
                                    @if($isVisible)
                                        <a href="{!! $route !!}" {!! $attributes->merge($attrs)->toHtml() !!}>
                                            <i class="{{ $action['icon'] }}"></i> @lang($action['label'])
                                        </a>
                                    @endif
                                @endif
                            @endforeach
                        @endif
                    </td>
                @endif
            </tr>
        @empty
            <tr>
                <td class="text-center" colspan="{{ count($columns) + ($resolvedActions->isNotEmpty() ? 1 : 0) }}">
                    @lang('No data available')
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@push('style')
    <style>
        .table-responsive {
            background: transparent;
            min-height: 350px;
        }

        .table td { color: #212529;}

        .dropdown-toggle::after {
            display: inline-block;
            margin-left: 0.255em;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
        }
    </style>
@endpush
