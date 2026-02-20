import { Components } from "@formio/js";
const NumberComponent = Components.components.number;

class CustomNumberComponent extends NumberComponent {
  static schema(...extend: Record<string, unknown>[]): Record<string, unknown> {
    return NumberComponent.schema(
      {
        type: "customnumber",
        label: "Custom Number",
        key: "customnumber",
        inputType: "number",
      },
      ...extend
    );
  }

  static get builderInfo() {
    return {
      title: "Custom Number",
      group: "basic",
      icon: "plus-minus",
      weight: 0,
      schema: CustomNumberComponent.schema(),
    };
  }

  render() {
    let baseHtml = super.render();

    baseHtml = baseHtml.replace(
      `<input`,
      `<div class="custom-number-wrapper">
        <div  class="custom-content">
          <button type="button" class="btn btn-secondary decrement">−</button>
          <input`
    );

    baseHtml = baseHtml.replace(
      /(<input[^>]*ref="input"[^>]*>)/,
      `$1
          <button type="button" class="btn btn-secondary increment">+</button>
          </div>
        </div>`
    );

    return baseHtml;
  }

  attach(element: HTMLElement) {
    super.attach(element);

    const input = element.querySelector("input") as HTMLInputElement;
    const incrementBtn = element.querySelector(
      ".increment"
    ) as HTMLButtonElement;
    const decrementBtn = element.querySelector(
      ".decrement"
    ) as HTMLButtonElement;

    const minValue = this.component.validate.min || '';

    if (incrementBtn && decrementBtn) {
      incrementBtn.addEventListener("click", () => {
        input.value = String(parseInt(input.value || "0", 10) + 1);
        this.updateValue();
      });

      decrementBtn.addEventListener("click", () => {
        const newValue = parseInt(input.value || "0", 10) - 1;

        if (newValue >= minValue) {
          input.value = String(newValue);
          this.updateValue();
        }
      });

      input.addEventListener('input', () => {
        if (input.value < minValue) {
          input.value = minValue.toString();
        }

        this.updateValue();
      });
    }
  }
}

export default CustomNumberComponent;
