#!/usr/bin/env bash
# Run from bim-lpms against local Sail. Only connection-local temporary tables are used.
set -euo pipefail
./vendor/bin/sail exec -T laravel.test php <<'PHP'
<?php
use App\Models\Tenant\PointTransaction as P;
use App\Services\Points\PointsService as S;
require 'vendor/autoload.php';
$app=require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

if (!$app->environment(['local', 'testing'])) exit(1);
DB::statement('CREATE TEMPORARY TABLE point_transactions (id bigint unsigned auto_increment primary key, customer_id bigint, points int,balance_after int,type varchar(30),uuid char(36),reference_type varchar(50),reference_id varchar(100),metadata json,description_en text,description_my text)');
DB::statement('CREATE TEMPORARY TABLE customers (id bigint, name text,member_code text,phone text,deleted_at timestamp null)');
foreach(['earn','expire','expire','redeem','transfer_out','transfer_in'] as $k=>$type){
$ref=[null,'1','EXP-DE','PAY-DE','TRF-OUT','TRF-IN'][$k];
DB::table('point_transactions')->insert(['customer_id'=>1,'points'=>1,'balance_after'=>1,'type'=>$type,'uuid'=>Str::uuid()->toString(),'reference_type'=>$k===3?'point_payment':'point_transaction','reference_id'=>$k<2?$ref:S::generateReference($ref),'metadata'=>$k<2?null:json_encode(['source_reference_id'=>$k===3?'abc-def':'1'])]);}
foreach(P::with('expiryCredit')->whereType('expire')->get() as $row) if($row->expiryCredit?->id!==1)throw new Exception('expiry');
$s=app(App\Services\Points\BillCancelService::class);
foreach(['ABC-DEF','abc-def',P::find(4)->reference_id] as $ref)if((new ReflectionMethod($s,'resolveLegs'))->invoke($s,'none',$ref)[0]->id!==4)throw new Exception('cancel');
foreach(['ABC-DEF','PAY-DE','TRF-IN','TRF-OUT','EXP-DE'] as $term){$q=P::query();(new ReflectionMethod(S::class,'applyPointHistoryListFilters'))->invoke(app(S::class),$q,['search'=>$term]);if(!$q->exists())throw new Exception('search');}
echo "Temporary table checks passed\n";
PHP
