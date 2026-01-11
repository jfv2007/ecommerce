<?php

namespace App\Livewire\Admin\Options;

use App\Livewire\Forms\Admin\Options\NewOptionForm;
use App\Models\Feature;
use App\Models\Option;
use Livewire\Attributes\On;
use Livewire\Component;

class ManageOptions extends Component
{
    public $options;

    public NewOptionForm $newOption;

    public function mount()
    {
        $this->options=Option::with('features')->get();
    }

    #[On('featureAdded')]
    public function updateOptionList()
    {
        $this->options = Option::with('features')->get();
    }

    public function deleteFeature(Feature $feature)
    {
        /* dd($feature); */
        $feature->delete();
        $this->options = Option::with('features')->get();
    }
    
    public function deleteOption(Option $option)
    {
        $option->delete();
        $this->options =Option::with('features')->get();
    }
    public function addFeature()
    { /* dd('hola'); */
        /* $this->newOption['features'][] = [
            'value' => '',
            'description' =>'',
        ]; */
        $this->newOption->addFeature();
    }

    public function removeFeature($index)
    {
        /* dd('hola'); */
        /* unset($this->newOption['features'][$index]);
        $this->newOption['features']=array_values($this->newOption['features']); */
        $this->newOption->removeFeature($index);
    }

    public function addOption()
    {
       /*  $rules = [
            'newOption.name' => 'required',
            'newOption.type' => 'required:in:1,2',
            'newOption.features' => 'required|array|min:1',
        ];

        foreach ($this->newOption['features'] as $index => $feature) {

            if ($this->newOption['type'] == 1) {
                $rules['newOption.features.' . $index . '.value'] = 'required';
            } else {
                //Color
                $rules['newOption.features.' . $index . '.value'] = 'required|regex:/^#[a-f0-9]{6}$/i';
            }
            $rules['newOption.features.' . $index . '.description'] = 'required|max:250';
        } */

        /* $this->validate($rules); */

       /*  $option =Option::create([
            'name' => $this->newOption['name'],
            'type' => $this->newOption['type'],
        ]);

        foreach($this->newOption['features'] as $feature){
            $option->features()->create([
                'value' => $feature['value'],
                'description' => $feature['description'],
            ]);
        }
 */

        $this->newOption->save();

        $this->options = Option::with('features')->get();

        /* $this->reset('openModal', 'newOption'); */

        $this->dispatch('swal', [
            'icon' => 'success',
            'title' => '!Bien hecho¡',
            'text' => 'La Opcion se agrego correctamente'
        ]);



    }
    public function render()
    {
        return view('livewire.admin.options.manage-options');
    }
}
