export const getUpdatedCustomizationFormContent = (product:  TProductItem) => {
    const sldDiscount = product.productOption?.filter(item => item.api.startsWith("sld"));
    const pickerOptions = product.productOption?.filter(item => item.api.startsWith("pick"));

    return product.customizationFormData && Object.keys(product.customizationFormData).reduce((acc, key) => {
        const slider = sldDiscount.find(item => item.api === key);
        const picker = pickerOptions.find(item => item.api === key);

        if (slider) {
            const newKey = key.replace(/^sld/, '');
            acc[newKey] = `${product.customizationFormData?.[key]}|${slider.price?.toFixed(2)}` +
            (slider.commission ? `|${slider.commission}` : '');
        } else if (picker) {
            const newKey = key.replace(/^pick/, '');
            const optionsTotal = product.productOption?.reduce((acc, option) => acc + (option.price || 0), 0) || 0;
            const pickerAmount = (((optionsTotal || 0) * (picker.amount || 1)) * (picker?.mod || 1)) - (optionsTotal || 0);
            acc[newKey] = `${picker.amount || 1}|${+pickerAmount.toFixed(2)}`;
        } else {
            acc[key] = product.customizationFormData?.[key];
        }
        return acc;
    }, {} as TCustomizationData);
};
