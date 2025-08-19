<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role ;


class roleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role1= Role::create(['name'=>'Admin']);
        
        $role2= Role::create(['name'=>'Almacenero']);
    
    Permission::create(['name'=>'livewire.areas'])->syncRoles($role1,$role2);

    Permission::create(['name'=>'livewire.areas.create'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.areas.edit'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.areas.destroy'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.areas.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.articles.create'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.articles.edit'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.articles.destroy'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.articles.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.brands.create'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.brands.edit'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.brands.destroy'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.brands.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.categories.create'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.categories.edit'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.categories.destroy'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.categories.index'])->syncRoles($role1,$role2);
  

    Permission::create(['name'=>'livewire.deliveryarts.create'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.deliveryarts.edit'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.deliveryarts.destroy'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.deliveryarts.index'])->syncRoles($role2,$role1);

    
    Permission::create(['name'=>'livewire.drivers.create'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.drivers.edit'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.drivers.destroy'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.drivers.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.dumpdrunks.create'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.dumpdrunks.edit'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.dumpdrunks.destroy'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.dumpdrunks.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.entrancearts.create'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.entrancearts.edit'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.entrancearts.destroy'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.entrancearts.index'])->syncRoles($role1,$role2);

    
    Permission::create(['name'=>'livewire.entries.create'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.entries.edit'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.entries.destroy'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.entries.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.exits.create'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.exits.edit'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.exits.destroy'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.exits.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.minerals.create'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.minerals.edit'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.minerals.destroy'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.minerals.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.products.create'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.products.edit'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.products.destroy'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.products.index'])->syncRoles($role1,$role2);

 
    Permission::create(['name'=>'livewire.providers.create'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.providers.edit'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.providers.destroy'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.providers.index'])->syncRoles($role1);


    Permission::create(['name'=>'livewire.registers.create'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.registers.edit'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.registers.destroy'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.registers.index'])->syncRoles($role1,$role2);

  
    Permission::create(['name'=>'livewire.returns.create'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.returns.edit'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.returns.destroy'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.returns.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.shoppings.create'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.shoppings.edit'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.shoppings.destroy'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.shoppings.index'])->syncRoles($role1);


    Permission::create(['name'=>'livewire.states.create'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.states.edit'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.states.destroy'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.states.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.stores.create'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.stores.edit'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.stores.destroy'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.stores.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.tools.create'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.tools.edit'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.tools.destroy'])->syncRoles($role1,$role2);
    Permission::create(['name'=>'livewire.tools.index'])->syncRoles($role1,$role2);


    Permission::create(['name'=>'livewire.users.create'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.users.edit'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.users.destroy'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.users.index'])->syncRoles($role1,$role2);

//role 1 = admin ; role2 = almacener
    
    Permission::create(['name'=>'livewire.deliverypuls.create'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.deliverypuls.edit'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.deliverypuls.destroy'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.deliverypuls.index'])->syncRoles($role1,$role2);


    
    Permission::create(['name'=>'livewire.workers.create'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.workers.edit'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.workers.destroy'])->syncRoles($role1);
    Permission::create(['name'=>'livewire.workers.index'])->syncRoles($role1,$role2);


    
    Permission::create(['name'=>'livewire.fuels.create'])->syncRoles($role2,$role1);
    Permission::create(['name'=>'livewire.fuels.edit'])->syncRoles($role2,$role1);
    Permission::create(['name'=>'livewire.fuels.destroy'])->syncRoles($role2,$role1);
    Permission::create(['name'=>'livewire.fuels.index'])->syncRoles($role2,$role1);


    
    Permission::create(['name'=>'livewire.explosives.create'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.explosives.edit'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.explosives.destroy'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.explosives.index'])->syncRoles($role1,$role2);


    
    Permission::create(['name'=>'livewire.expansec.create'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.expansec.edit'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.expansec.destroy'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.expansec.index'])->syncRoles($role1,$role2);


    /*
    Permission::create(['name'=>'livewire.expansee.create'])->syncRoles($$role2);
    Permission::create(['name'=>'livewire.expansee.edit'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.expansee.destroy'])->syncRoles($role2);
    Permission::create(['name'=>'livewire.expansee.index'])->syncRoles($role1,$role2);*/
//role 1 = admin ; role2 = almacener
    Permission::create(['name'=>'livewire.products.expire'])->syncRoles($role2);

    Permission::create(['name'=>'livewire.deliveryarts.demanda'])->syncRoles($role1,$role2);

    Permission::create(['name'=>'livewire.pdf'])->syncRoles($role1,$role2);

    Permission::create(['name'=>'livewire.delivery.dev'])->syncRoles($role1,$role2);

    }
}
