// import { ChangeEvent, useState } from "react";

// import { StepThreeData } from "@/store/slices/checkoutOrder/checkoutOrder.types";

// export type TFormDataThirdStep = Pick<
//   StepThreeData,
//   "cardNumber" | "nameOnCard" | "securityCode" | "expirationDate"
// >;

// interface FormErrors {
//   cardNumber?: string;
//   nameOnCard?: string;
//   securityCode?: string;
//   expirationDate?: string;
// }

// interface FormErrors {
//   cardNumber?: string;
//   nameOnCard?: string;
//   securityCode?: string;
//   expirationDate?: string;
// }

// const useFormValidationThirdStep = (initialState: TFormDataThirdStep) => {
//   const [formData, setFormData] = useState<TFormDataThirdStep>(initialState);
//   const [errors, setErrors] = useState<FormErrors>({});
//   const [isSubmitted, setIsSubmitted] = useState(false);

//   const validateCardNumber = (cardNumber: string) => {
//     const cardNumberRegex = /^\d{4} \d{4} \d{4} \d{4}$/;
//     return cardNumberRegex.test(cardNumber);
//   };

//   const validateExpirationDate = (expirationDate: string) => {
//     const expirationDateRegex = /^(0[1-9]|1[0-2])\/\d{4}$/;
//     return expirationDateRegex.test(expirationDate);
//   };

//   const validateField = (name: string, value: string) => {
//     let error = "";

//     switch (name) {
//       case "cardNumber":
//         if (!value) error = "Card number is required";
//         else if (!validateCardNumber(value))
//           error = "Card number format is invalid";
//         break;
//       case "nameOnCard":
//         if (!value) error = "Name on card is required";
//         break;
//       case "securityCode":
//         if (!value) error = "Security code is required";
//         break;
//       case "expirationDate":
//         if (!value) error = "Expiration date is required";
//         else if (!validateExpirationDate(value))
//           error = "Expiration date format is invalid";
//         break;
//       default:
//         break;
//     }

//     return error;
//   };
//   const handleChange = (e: ChangeEvent<HTMLInputElement>) => {
//     const { name, value } = e.target;

//     if (name === "cardNumber") {
//       const formattedCardNumber = value
//         .replace(/\D/g, "")
//         .replace(/(\d{4})(?=\d)/g, "$1 ")
//         .trim();

//       if (formattedCardNumber.length <= 19) {
//         setFormData((prev) => ({ ...prev, cardNumber: formattedCardNumber }));

//         if (isSubmitted && formattedCardNumber.length === 19) {
//           const fieldError = validateField(name, formattedCardNumber);
//           setErrors((prevErrors) => ({
//             ...prevErrors,
//             [name]: fieldError,
//           }));
//         }
//       }
//     } else if (name === "expirationDate") {
//       let input = value.replace(/\D/g, "");
//       if (input.length > 6) input = input.slice(0, 6);
//       if (input.length >= 3) input = `${input.slice(0, 2)}/${input.slice(2)}`;

//       setFormData((prev) => ({ ...prev, expirationDate: input }));

//       if (isSubmitted) {
//         const fieldError = validateField(name, input);
//         setErrors((prevErrors) => ({
//           ...prevErrors,
//           [name]: fieldError,
//         }));
//       }
//     } else {
//       setFormData((prev) => ({ ...prev, [name]: value }));

//       if (isSubmitted) {
//         const fieldError = validateField(name, value);
//         setErrors((prevErrors) => ({
//           ...prevErrors,
//           [name]: fieldError,
//         }));
//       }
//     }
//   };

//   const handleSetFormData = (data: TFormDataThirdStep) => {
//     setFormData({
//       cardNumber: data.cardNumber,
//       nameOnCard: data.nameOnCard,
//       securityCode: data.securityCode,
//       expirationDate: data.expirationDate,
//     });
//   };

//   const validateForm = () => {
//     const newErrors: FormErrors = {};

//     for (const key in formData) {
//       const error = validateField(
//         key,
//         formData[key as keyof TFormDataThirdStep]
//       );
//       if (error) newErrors[key as keyof FormErrors] = error;
//     }

//     setErrors(newErrors);
//     return Object.keys(newErrors).length === 0;
//   };

//   const handleSubmit = () => {
//     setIsSubmitted(true);
//     return validateForm();
//   };

//   return {
//     formData,
//     errors,
//     handleChange,
//     handleSubmit,
//     handleSetFormData,
//   };
// };

// export default useFormValidationThirdStep;
