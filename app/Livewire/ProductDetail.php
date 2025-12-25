<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Setting;
use App\Models\Category;

use Livewire\Component;

class ProductDetail extends Component
{
    public $product;
    public $settings;
    public $categories;
    public $orderCount;
    public $selectedImage = 0;
    public $selectedVariant = null;
    public $selectedVariantId = null;
    public $selectedVariantType1 = null;
    public $selectedVariantOption1 = null;
    public $selectedVariantType2 = null;
    public $selectedVariantOption2 = null;
    public $variantTypes = [];
    public $availableOptions = [];
    
    public function mount($slug)
    {
        $this->product = Product::with(['category', 'product_variants'])->where('slug', $slug)->firstOrFail();
        $this->settings = Setting::first();
        $this->categories = Category::take(4)->get();
        $this->orderCount = $this->product->orders()->count();
        
        // Initialize variant types and options
        $this->initializeVariantData();
        
        // Do NOT auto-select any variant on load
        $this->selectedVariant = null;
        $this->selectedVariantId = null;
        $this->selectedVariantType1 = null;
        $this->selectedVariantOption1 = null;
        $this->selectedVariantType2 = null;
        $this->selectedVariantOption2 = null;
    }
    
    private function initializeVariantData()
    {
        // Collect all unique variant types from both columns
        $type1s = $this->product->product_variants
            ->whereNotNull('variant_type1')
            ->pluck('variant_type1')
            ->unique()
            ->filter()
            ->values();
            
        $type2s = $this->product->product_variants
            ->whereNotNull('variant_type2')
            ->pluck('variant_type2')
            ->unique()
            ->filter()
            ->values();
            
        $this->variantTypes = $type1s->merge($type2s)->unique()->values()->toArray();

        // Do NOT auto-select first variant on page load
        $this->selectedVariantOption1 = null;
        $this->selectedVariantOption2 = null;
        $this->selectedVariant = null;

        // Initialize available options based on current selections
        $this->updateAvailableOptions();
    }
    
    public function getFirstVariantType()
    {
        if ($this->product->product_variants->isNotEmpty()) {
            return $this->product->product_variants->first()->variant_type1;
        }
        return null;
    }
    
    public function getSecondVariantType()
    {
        if ($this->product->product_variants->isNotEmpty()) {
            return $this->product->product_variants->first()->variant_type2;
        }
        return null;
    }
    
    private function updateAvailableOptions()
    {
        $this->availableOptions = [];
        
        foreach ($this->variantTypes as $variantType) {
            $options = [];
            
            // Get all variants that match current selection constraints
            $filteredVariants = $this->product->product_variants;
            
            // Filter based on current selections
            if ($this->selectedVariantOption1 && $variantType !== $this->getVariantTypeForOption1()) {
                $filteredVariants = $filteredVariants->filter(function ($variant) {
                    return $variant->variant_option1 === $this->selectedVariantOption1 ||
                           $variant->variant_option2 === $this->selectedVariantOption1;
                });
            }
            
            if ($this->selectedVariantOption2 && $variantType !== $this->getVariantTypeForOption2()) {
                $filteredVariants = $filteredVariants->filter(function ($variant) {
                    return $variant->variant_option1 === $this->selectedVariantOption2 ||
                           $variant->variant_option2 === $this->selectedVariantOption2;
                });
            }
            
            // Collect options for this variant type from filtered variants
            foreach ($filteredVariants as $variant) {
                if ($variant->variant_type1 === $variantType && $variant->variant_option1) {
                    $options[] = $variant->variant_option1;
                }
                if ($variant->variant_type2 === $variantType && $variant->variant_option2) {
                    $options[] = $variant->variant_option2;
                }
            }
            
            $this->availableOptions[$variantType] = array_unique($options);
        }
        
        // Validate current selections and null if no matching variants exist
        $this->validateCurrentSelections();
    }
    
    private function getVariantTypeForOption1()
    {
        if (!$this->selectedVariantOption1) return null;
        
        foreach ($this->product->product_variants as $variant) {
            if ($variant->variant_option1 === $this->selectedVariantOption1) {
                return $variant->variant_type1;
            }
            if ($variant->variant_option2 === $this->selectedVariantOption1) {
                return $variant->variant_type2;
            }
        }
        return null;
    }
    
    private function getVariantTypeForOption2()
    {
        if (!$this->selectedVariantOption2) return null;
        
        foreach ($this->product->product_variants as $variant) {
            if ($variant->variant_option1 === $this->selectedVariantOption2) {
                return $variant->variant_type1;
            }
            if ($variant->variant_option2 === $this->selectedVariantOption2) {
                return $variant->variant_type2;
            }
        }
        return null;
    }
    
    private function validateCurrentSelections()
    {
        // Check if current combination has matching variants
        $hasMatchingVariant = $this->product->product_variants->filter(function ($variant) {
            $option1Match = !$this->selectedVariantOption1 || 
                           $variant->variant_option1 === $this->selectedVariantOption1 || 
                           $variant->variant_option2 === $this->selectedVariantOption1;
                           
            $option2Match = !$this->selectedVariantOption2 || 
                           $variant->variant_option1 === $this->selectedVariantOption2 || 
                           $variant->variant_option2 === $this->selectedVariantOption2;
                           
            return $option1Match && $option2Match;
        })->isNotEmpty();
        
        // If no matching variant exists, null the invalid selections
        if (!$hasMatchingVariant) {
            // Check which option is causing the mismatch
            $option1Valid = $this->isOptionValid($this->selectedVariantOption1);
            $option2Valid = $this->isOptionValid($this->selectedVariantOption2);
            
            if (!$option1Valid) {
                $this->selectedVariantOption1 = null;
            }
            if (!$option2Valid) {
                $this->selectedVariantOption2 = null;
            }
        }
    }
    
    private function isOptionValid($option)
    {
        if (!$option) return true;
        
        return $this->product->product_variants->filter(function ($variant) use ($option) {
            return $variant->variant_option1 === $option || $variant->variant_option2 === $option;
        })->isNotEmpty();
    }
    
    public function updatedSelectedVariantId($variantId)
    {
        if ($variantId) {
            $this->selectedVariant = $this->product->product_variants->find($variantId);
            if ($this->selectedVariant) {
                $this->selectedVariantType1 = $this->selectedVariant->variant_type1;
                $this->selectedVariantOption1 = $this->selectedVariant->variant_option1;
                $this->selectedVariantType2 = $this->selectedVariant->variant_type2;
                $this->selectedVariantOption2 = $this->selectedVariant->variant_option2;
            }
        }
    }
    
    public function updatedSelectedVariantOption1()
    {
        // Set type based on chosen option1
        $this->selectedVariantType1 = $this->getVariantTypeForOption1();
        
        $this->updateAvailableOptions();
        $this->updateSelectedVariant();
        
        // Dispatch browser event for radio button UI updates
        $this->dispatch('variant-option-updated', [
            'type' => 'option1',
            'value' => $this->selectedVariantOption1
        ]);
    }

    public function updatedSelectedVariantOption2()
    {
        // Set type based on chosen option2
        $this->selectedVariantType2 = $this->getVariantTypeForOption2();
        
        $this->updateAvailableOptions();
        $this->updateSelectedVariant();
    }
    
    public function updateSelectedVariant()
    {
        // If selection is not complete yet, don't pick a variant
        if (!$this->isVariantSelectionComplete()) {
            $this->selectedVariant = null;
            $this->selectedVariantId = null;
            return;
        }

        // Determine types from selected options if not already set
        if (!$this->selectedVariantType1) {
            $this->selectedVariantType1 = $this->getVariantTypeForOption1();
        }
        if (!$this->selectedVariantType2) {
            $this->selectedVariantType2 = $this->getVariantTypeForOption2();
        }

        $variant = $this->product->product_variants->first(function ($v) {
            // If only one variant type exists in product, match only selected option1
            if (!$this->hasMultipleVariantTypes()) {
                if ($this->selectedVariantOption1) {
                    return (
                        ($v->variant_type1 == $this->selectedVariantType1 && $v->variant_option1 == $this->selectedVariantOption1) ||
                        ($v->variant_type2 == $this->selectedVariantType1 && $v->variant_option2 == $this->selectedVariantOption1)
                    );
                }
                return false;
            }

            // Two variant types: match both selections
            $matchFirst = false;
            $matchSecond = false;

            if ($this->selectedVariantType1 && $this->selectedVariantOption1) {
                $matchFirst = (
                    ($v->variant_type1 == $this->selectedVariantType1 && $v->variant_option1 == $this->selectedVariantOption1) ||
                    ($v->variant_type2 == $this->selectedVariantType1 && $v->variant_option2 == $this->selectedVariantOption1)
                );
            }
            if ($this->selectedVariantType2 && $this->selectedVariantOption2) {
                $matchSecond = (
                    ($v->variant_type1 == $this->selectedVariantType2 && $v->variant_option1 == $this->selectedVariantOption2) ||
                    ($v->variant_type2 == $this->selectedVariantType2 && $v->variant_option2 == $this->selectedVariantOption2)
                );
            }

            return $matchFirst && $matchSecond;
        });
        
        if ($variant) {
            $this->selectedVariant = $variant;
            $this->selectedVariantId = $variant->id;
        }
    }
    
    public function hasMultipleVariantTypes()
    {
        // Check if any variant has both variant_type1 and variant_type2
        return $this->product->product_variants->filter(function ($variant) {
            return !empty($variant->variant_type1) && !empty($variant->variant_type2);
        })->isNotEmpty();
    }
    
    public function getVariantTypesCount()
    {
        return count($this->variantTypes);
    }
    
    public function getAvailableOptionsForType($variantType)
    {
        return $this->availableOptions[$variantType] ?? [];
    }
    
    public function isVariantSelectionComplete()
    {
        if (!$this->hasMultipleVariantTypes()) {
            return !empty($this->selectedVariantOption1);
        }
        
        return !empty($this->selectedVariantOption1) && !empty($this->selectedVariantOption2);
    }
    
    public function selectVariantOption1($option)
    {
        // Toggle behavior: unselect if clicking the same option
        if ($this->selectedVariantOption1 === $option) {
            $this->selectedVariantOption1 = null;
        } else {
            $this->selectedVariantOption1 = $option;
        }
        $this->updatedSelectedVariantOption1();
    }

    public function selectVariantOption2($option)
    {
        // Toggle behavior: unselect if clicking the same option
        if ($this->selectedVariantOption2 === $option) {
            $this->selectedVariantOption2 = null;
        } else {
            $this->selectedVariantOption2 = $option;
        }
        $this->updatedSelectedVariantOption2();
    }
    
    public function isOptionDisabled($variantType, $option)
    {
        // If no second variant is selected, all options are enabled
        if (!$this->selectedVariantOption2) {
            return false;
        }
        
        // Check if this option combination exists in any variant
        $hasMatchingVariant = $this->product->product_variants->filter(function ($variant) use ($variantType, $option) {
            $option1Match = false;
            $option2Match = false;
            
            // Check if the option matches this variant type
            if ($variant->variant_type1 === $variantType && $variant->variant_option1 === $option) {
                $option1Match = true;
            } elseif ($variant->variant_type2 === $variantType && $variant->variant_option2 === $option) {
                $option1Match = true;
            }
            
            // Check if the selected option2 matches this variant
            if ($variant->variant_option1 === $this->selectedVariantOption2 || 
                $variant->variant_option2 === $this->selectedVariantOption2) {
                $option2Match = true;
            }
            
            return $option1Match && $option2Match;
        })->isNotEmpty();
        
        return !$hasMatchingVariant;
    }

    public function isOption2Disabled($variantType, $option)
    {
        // If no first variant is selected, all options are enabled
        if (!$this->selectedVariantOption1) {
            return false;
        }

        // Check if this option combination exists in any variant
        $hasMatchingVariant = $this->product->product_variants->filter(function ($variant) use ($variantType, $option) {
            $option2Match = false;
            $option1Match = false;

            // Check if the option matches this variant type for option2
            if ($variant->variant_type1 === $variantType && $variant->variant_option1 === $option) {
                $option2Match = true;
            } elseif ($variant->variant_type2 === $variantType && $variant->variant_option2 === $option) {
                $option2Match = true;
            }

            // Check if the selected option1 matches this variant
            if ($variant->variant_option1 === $this->selectedVariantOption1 ||
                $variant->variant_option2 === $this->selectedVariantOption1) {
                $option1Match = true;
            }

            return $option2Match && $option1Match;
        })->isNotEmpty();

        return !$hasMatchingVariant;
    }
    
    public function getAllOptionsForType($variantType)
    {
        $allOptions = [];
        
        foreach ($this->product->product_variants->sortBy('id') as $variant) {
            if ($variant->variant_type1 === $variantType && $variant->variant_option1) {
                $allOptions[] = $variant->variant_option1;
            }
            if ($variant->variant_type2 === $variantType && $variant->variant_option2) {
                $allOptions[] = $variant->variant_option2;
            }
        }
        
        return array_unique($allOptions);
    }
    
    
    public function buyNow()
    {
        // Prevent checkout until variant selection is complete
        if (!$this->isVariantSelectionComplete()) {
            $this->dispatch('variant-selection-incomplete');
            return null;
        }

        // Logic untuk beli langsung dengan variant yang dipilih
        $params = ['slug' => $this->product->slug];
        if ($this->selectedVariantId) {
            $params['variant_id'] = $this->selectedVariantId;
        }
        return redirect()->route('checkout', $params);
    }
    
    public function getCurrentPrice()
    {
        if ($this->selectedVariant) {
            return $this->selectedVariant->price;
        }
        return $this->product->price ?? 0;
    }
    
    public function getCurrentFinalPrice()
    {
        if ($this->selectedVariant) {
            return $this->selectedVariant->final_price;
        }
        return $this->product->final_price ?? 0;
    }
    
    public function hasCurrentDiscount()
    {
        if ($this->selectedVariant) {
            return $this->selectedVariant->hasDiscount();
        }
        return $this->product->hasDiscount();
    }
    
    public function getCurrentDiscountPercentage()
    {
        if ($this->selectedVariant && $this->selectedVariant->hasDiscount()) {
            return round((($this->selectedVariant->price - $this->selectedVariant->discount_price) / $this->selectedVariant->price) * 100);
        }
        
        if (!$this->product->hasDiscount()) {
            return 0;
        }
        
        return round((($this->product->price - $this->product->discount_price) / $this->product->price) * 100);
    }
    
    public function discountPercentage()
    {
        return $this->getCurrentDiscountPercentage();
    }
    
    public function formatPrice($price)
    {
        return 'Rp ' . number_format($price, 0, ',', '.');
    }
    
    
    public function render()
    {
        return view('livewire.product-detail')
            ->layout('layouts.app', [
                'setting' => $this->settings,
                'categories' => $this->categories,
            ])
            ->title($this->product->name . ' - ' . $this->settings->store_name);
    }
}