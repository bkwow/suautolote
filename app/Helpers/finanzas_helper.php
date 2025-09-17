<?php
function generarCalendario(
  float $capital, float $tasaAnual, int $plazoMeses, string $fechaInicio,
  float $seguroMes = 0.0, float $otrosMes = 0.0
): array {
  $r = $tasaAnual / 12.0;
  $n = $plazoMeses;
  $cuotaFinanc = ($capital * ($r * pow(1+$r, $n))) / (pow(1+$r, $n) - 1);
  $saldo = $capital;
  $cal = [];
  $fecha = new DateTime($fechaInicio);

  for ($i=1; $i <= $n; $i++) {
    $interes = round($saldo * $r, 2);
    $capitalCuota = round($cuotaFinanc - $interes, 2);
    if ($capitalCuota > $saldo) $capitalCuota = $saldo;
    $saldo = round($saldo - $capitalCuota, 2);
    $cuotaTotal = round($cuotaFinanc + $seguroMes + $otrosMes, 2);

    $cal[] = [
      'nro' => $i,
      'fecha_venc' => $fecha->format('Y-m-d'),
      'cuota_total' => $cuotaTotal,
      'capital' => $capitalCuota,
      'interes' => $interes,
      'seguro' => $seguroMes,
      'otros' => $otrosMes,
      'saldo_post' => $saldo
    ];
    $fecha->modify('+1 month');
  }
  return $cal;
}
