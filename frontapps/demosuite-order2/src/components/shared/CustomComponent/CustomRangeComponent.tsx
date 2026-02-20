import { Components } from "@formio/js";
const NumberComponent = Components.components.number;

class CustomRangeComponent extends NumberComponent {
  static schema(...extend: Record<string, unknown>[]): Record<string, unknown> {
    return NumberComponent.schema(
      {
        type: "customrange",
        label: "Custom Range",
        key: "customrange",
        inputType: "number",
      },
      ...extend
    );
  }

  static get builderInfo() {
    return {
      title: "Custom Range",
      group: "basic",
      icon: "plus-minus",
      weight: 0,
      schema: CustomRangeComponent.schema(),
    };
  }
  render() {
    let baseHtml = super.render();

    baseHtml = baseHtml.replace(
      `<input`,
      `<div class="custom-range-wrapper">
        <div class="custom-range-content">
          <input`
    );

    baseHtml = baseHtml.replace(
      /(<input[^>]*ref="input"[^>]*>)/,
      `$1
          <div class="custom-range-slider">
          <input type="range" min="1" max="8" value="0" class="slider" id="myRange">
            <div class="custom-range-minMax"><p class="min-value"></p>
            <p class="max-value"></p></div>
          </div>
        </div>
      </div>`
    );

    return baseHtml;
  }


  attach(element: HTMLElement) {
    super.attach(element);

    const input = element.querySelector("input[type='text']") as HTMLInputElement;
    const slider = element.querySelector("input.slider") as HTMLInputElement;
    const start = element.querySelector("p.min-value") as HTMLInputElement;
    const finish = element.querySelector("p.max-value") as HTMLInputElement;

    if (input && slider) {
      const minValue = this.component.validate.min || '';
      const maxValue = this.component.validate.max || '';

      slider.min = minValue.toString();
      slider.max = maxValue.toString();

      slider.value = input.value || minValue.toString();
      input.value = input.value || minValue.toString();

      start.textContent = minValue.toString();
      finish.textContent = maxValue.toString();

      slider.addEventListener('input', () => {
        if (input.value.length === 0) {
          slider.value = minValue.toString();
        }
        input.value = slider.value;

        this.updateValue(slider.value);
      });

      input.addEventListener('input', () => {
        if (input.value.length === 0) {
          input.value = minValue.toString();
          slider.value = minValue.toString();
        } else {
          slider.value = input.value;
        }
      });
    }
  }
}

export default CustomRangeComponent;
