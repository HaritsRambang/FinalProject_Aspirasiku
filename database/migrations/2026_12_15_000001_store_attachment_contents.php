<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB,Schema,Storage};
return new class extends Migration {
    public function up(): void {
        if(DB::getDriverName()==='mysql') DB::statement('ALTER TABLE attachments ADD file_contents LONGBLOB NULL');
        else Schema::table('attachments',fn(Blueprint $t)=>$t->binary('file_contents')->nullable());
        DB::table('attachments')->select(['id','file_path'])->orderBy('id')->chunkById(50,function($rows){
            foreach($rows as $row) if(Storage::disk('local')->exists($row->file_path)) {
                DB::table('attachments')->where('id',$row->id)->update(['file_contents'=>Storage::disk('local')->get($row->file_path)]);
            }
        });
    }
    public function down(): void { Schema::table('attachments',fn(Blueprint $t)=>$t->dropColumn('file_contents')); }
};
