const $table              = $('#Garage');
const GarageColumns = [];

$table.bootstrapTable({
    locale: 'en-US',
    // columns: GarageColumns,
    buttonsAlign: 'end',

    cache: false,

    escape: false,

    icons: {
        paginationSwitchDown: 'fa-caret-square-down',
        paginationSwitchUp: 'fa-caret-square-up',
        refresh: 'fa-sync',
        toggleOff: 'fa-toggle-off',
        toggleOn: 'fa-toggle-on',
        columns: 'fa-th-list',
        fullscreen: 'fa-expand', // fa-arrows-alt
        detailOpen: 'fa-plus',
        detailClose: 'fa-minus'
    },
    iconSize: 'sm',
    iconsPrefix: 'fa', // fa-solid

    // Pagination
    pagination: true,
    pageSize: 16,
    pageList: [16, 32, 48, 64, 80, 96, 'all'],
    paginationLoop: true,
    paginationHAlign: 'end',
    paginationVAlign: 'bottom',
    showExtendedPagination: true,
    showPaginationSwitch: true,

    // Recherche
    search: true,
    searchAlign: 'start',
    searchAccentNeutralise: true,
    searchHighlight: true,
    searchTimeOut: 300,
    trimOnSearch: true,
    visibleSearch: false,
    showSearchButton: false,
    showSearchClearButton: true,

    silentSort: false,

    showButtonIcons: true,
    showButtonText: false,
    showColumns: true,
    showColumnsSearch: true,
    showColumnsToggleAll: true,
    showFullscreen: false,
})
