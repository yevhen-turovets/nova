function formatKey(str: string, removeStr?: string) {
  if (removeStr) {
    str = str.replace(new RegExp(`^${removeStr}`), '');
  }

  str = str
    .replace(/([a-z])([A-Z])/g, '$1 $2')
    .replace(/([0-9]+)/g, ' $1')
    .trim();

  return str.charAt(0).toUpperCase() + str.slice(1);
}

function findComponentByKey(form: TCustomizationForm, key: string) {
  function search(components?: TCustomizationComponent[]): TCustomizationComponent | null {
      if (!components) return null;

      for (const item of components) {
          if (item.key === key) {
              return item;
          }
          const found = search(item.components);
          if (found) return found;
      }
      return null;
  }

  return search(form.components);
}

function containsHTML(str: string) {
  return /<\/?[a-z][\s\S]*>/i.test(str);
}

export const addExtraProducts = (data: any, customizationForm: TCustomizationForm): TProductOption[] => {
  const products: TProductOption[] = [];

  Object.entries(data).forEach(([key, value]) => {
    if (key && value) {
      const customComponent = findComponentByKey(customizationForm, key);
      const fieldName = customComponent && customComponent.label;
      const optionData = customComponent?.values || customComponent?.data?.values;

      if (key.startsWith("pick") && (typeof value === "number")) {
        const pickerElement = document.querySelector('.formio-component-customnumber:not(.formio-hidden)');

        const modifier = pickerElement?.querySelector('.customnumber-mod')?.textContent;
        const preparedFiledName = fieldName && containsHTML(fieldName)
        ? pickerElement?.querySelector('#labelName')?.textContent
        : "";

        products.push({ label: formatKey(key, "pick"), field: preparedFiledName || key.replace(/^pick/, ""), amount: value, mod: modifier ? +modifier : 1, api: key });
        return;
      }

      if (key.startsWith("sld") && (typeof value === "number" || typeof value === "string")) {
        const discountElements = document.querySelectorAll('.formio-component-customrange:not(.formio-hidden)');

        discountElements.forEach(discountElement  => {
          if (Array.from(discountElement.classList).some(className => className.includes(key))) {
              const sldPriceElement = discountElement.querySelector('.sldPrice');
              const sldCommission = discountElement.querySelector('.sldCommission')?.textContent?.trim();
              const preparedFiledName = fieldName && containsHTML(fieldName)
              ? discountElement.querySelector('#labelName')?.textContent
              : "";

              if (sldPriceElement && sldPriceElement.textContent) {
                    products.push({
                      label: formatKey(key, "sld"),
                      field: preparedFiledName || key,
                      price: +(+value * parseFloat(sldPriceElement.textContent.trim().replace(/[^\d.-]/g, ''))).toFixed(2),
                      api: key,
                      ...(sldCommission ? { commission: sldCommission } : {})
                    });
              }
          }
        });
        return;
      }

      if (typeof value === "object") {
        Object.entries(value).forEach(([key, value]) => {
            if (value === true) {
              const parts = key.split("|");
              let labelFromOption = optionData?.find(v => v.value === key)?.label;

              if (labelFromOption && containsHTML(labelFromOption)) {
                const doc = new DOMParser().parseFromString(labelFromOption, "text/html");
                labelFromOption = doc.getElementById("labelName")?.textContent ?? "";
              }

              products.push({
                label: labelFromOption || parts[0],
                field: fieldName || key,
                price: parts.length > 1 ? parseFloat(parts[1]) : 0,
                api: key
              });
            }
        })
      } else if (typeof value === "string"){
        const parts = value.split("|");
        let labelFromOption = optionData?.find(v => v.value === value)?.label;

        if (labelFromOption && containsHTML(labelFromOption)) {
          const doc = new DOMParser().parseFromString(labelFromOption, "text/html");
          labelFromOption = doc.getElementById("labelName")?.textContent ?? "";
        }

        const price = parts.length > 1 ? parseFloat(parts[1]) : 0;
        products.push({
          label: labelFromOption || parts[0],
          field: fieldName || key,
          price: price,
          api: key});
      }
    }
    });

  return products;
};
