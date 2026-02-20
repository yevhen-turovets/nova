import { useEffect, useState } from "react";

const useHasModalOpen = () => {
  const [isModalHash, setIsModalHash] = useState<string | null>(null);

  useEffect(() => {
    const handleHashChange = () => {
      const modalHash = window.location.hash;

      if (modalHash === "#modalCustomization") {
        setIsModalHash(modalHash);
      }
    };
    handleHashChange();
    window.addEventListener("hashchange", handleHashChange);

    return () => {
      window.removeEventListener("hashchange", handleHashChange);
    };
  }, []);

  return [isModalHash, setIsModalHash] as const;
};

export default useHasModalOpen;
// const useHasModalOpen = () => {
//   const [isModalHash, setIsModalHash] = useState<string | null>(null);

//   useEffect(() => {
//     const handleHashChange = () => {
//       const modalHash = window.location.hash;

//       if (modalHash) {
//         setIsModalHash(modalHash);
//       } else {
//         setIsModalHash(null);
//       }
//     };
//     handleHashChange();
//     window.addEventListener("hashchange", handleHashChange);

//     return () => {
//       window.removeEventListener("hashchange", handleHashChange);
//     };
//   }, []);

//   return [isModalHash, setIsModalHash] as const;
// };

// export default useHasModalOpen;
