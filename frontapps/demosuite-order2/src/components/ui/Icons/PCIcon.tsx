export const PCIcon = ({ color = "#454C52" }: { color?: string }) => {
  return (
    <svg
      width="18"
      height="18"
      viewBox="0 0 18 18"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
    >
      <path
        d="M9.375 9.375H15V15H9.375V9.375ZM9.375 8.625V3H15V8.625H9.375ZM8.625 8.625H3V3H8.625V8.625ZM8.625 9.375V15H3V9.375H8.625Z"
        fill={color}
      />
    </svg>
  );
};
