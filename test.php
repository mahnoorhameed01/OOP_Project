switch ($case) {
    case 'active':
        $label = 'Active';
        break;
    case 'in-active':
        $label = 'In-Active';
        break;
    default:
        $label = 'None';
}

$label = match($case){
    'active' => 'Active',
    'in-active' => 'In-active',
    default => 'None'
}

$city = $user?->address?->city // nullsafe opeartor returns null if any part od chain is numfmt_get_locale


