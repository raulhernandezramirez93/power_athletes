"use client";

import { useId, useState } from "react";
import { AnimatePresence, motion } from "motion/react";
import { Plus } from "lucide-react";
import type { Faq as FaqType } from "@/types/content";

function FaqItem({ faq, defaultOpen }: { faq: FaqType; defaultOpen: boolean }) {
  const [open, setOpen] = useState(defaultOpen);
  const id = useId();
  return (
    <li className="faq__item">
      <h3 className="faq__question">
        <button
          type="button"
          className="faq__button"
          aria-expanded={open}
          aria-controls={`${id}-answer`}
          id={`${id}-q`}
          onClick={() => setOpen((v) => !v)}
        >
          {faq.question}
          <Plus className="faq__icon" aria-hidden="true" />
        </button>
      </h3>
      <AnimatePresence initial={false}>
        {open && (
          <motion.div
            id={`${id}-answer`}
            role="region"
            aria-labelledby={`${id}-q`}
            className="faq__answer"
            initial={{ height: 0, opacity: 0 }}
            animate={{ height: "auto", opacity: 1 }}
            exit={{ height: 0, opacity: 0 }}
            transition={{ duration: 0.3, ease: [0.22, 1, 0.36, 1] }}
          >
            <p>{faq.answer}</p>
          </motion.div>
        )}
      </AnimatePresence>
    </li>
  );
}

export function FaqList({ faqs }: { faqs: FaqType[] }) {
  return (
    <ul className="faq">
      {faqs.map((f, i) => (
        <FaqItem key={f.question} faq={f} defaultOpen={i === 0} />
      ))}
    </ul>
  );
}
