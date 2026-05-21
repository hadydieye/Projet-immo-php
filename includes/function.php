<?php
function format_gnf($montant) {
    return number_format($montant, 0, ',', ' ') . ' GNF';
}
