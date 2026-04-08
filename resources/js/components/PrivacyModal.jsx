import { useEffect, useState } from "react";

const PrivacyModal = ({ isOpen, onClose }) => {
  const [visible, setVisible] = useState(isOpen);

  useEffect(() => {
    if (isOpen) {
      setVisible(true);
      return;
    }

    const timer = setTimeout(() => setVisible(false), 200);
    return () => clearTimeout(timer);
  }, [isOpen]);

  if (!visible) return null;

  return (
    <div
      className={`fixed inset-0 z-50 flex items-center justify-end px-4 transition-opacity duration-200 ${
        isOpen ? "opacity-100" : "opacity-0"
      }`}
    >
      <div className="absolute inset-0 bg-black/40" onClick={onClose} />

      <div
        className={`relative w-full max-w-xl rounded-xl bg-white p-6 shadow-2xl transition-all duration-200 mr-4 lg:mr-12 ${
          isOpen ? "translate-x-0 opacity-100" : "translate-x-6 opacity-0"
        }`}
      >
        <button
          onClick={onClose}
          className="absolute right-4 top-4 text-gray-400 hover:text-gray-600"
          aria-label="Cerrar"
        >
          ✕
        </button>

        <div className="mb-4 flex items-center gap-2">
          <span className="text-2xl">🔐</span>
          <h2 className="text-xl font-bold text-gray-800">
            Privacidad y Protección de Datos
          </h2>
        </div>

        <div className="space-y-4 text-sm text-gray-600">
          <p>
            Esta aplicación gestiona datos personales básicos del profesorado con
            el único objetivo de organizar las reservas y el uso de los recursos
            del centro educativo.
          </p>

          <p>
            El tratamiento de los datos se realiza conforme al RGPD (UE 2016/679)
            y la LOPDGDD (Ley Orgánica 3/2018).
          </p>

          <h3 className="text-lg font-semibold text-gray-800">
            ¿Cómo protegemos tus datos?
          </h3>

          <ul className="space-y-2">
            <li>✓ Solo se almacenan los datos necesarios</li>
            <li>✓ Acceso restringido y por roles</li>
            <li>✓ Cada usuario solo ve su información</li>
            <li>✓ Uso de identificadores internos seguros</li>
          </ul>
        </div>
      </div>
    </div>
  );
};

export default PrivacyModal;
