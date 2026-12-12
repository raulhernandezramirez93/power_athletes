"use client";

import { motion } from "motion/react";
import type { Hero } from "@/types/content";
import { Media } from "@/components/ui/Media";
import { Button } from "@/components/ui/Button";

const ease = [0.22, 1, 0.36, 1] as const;

export function PageHero({
  hero,
  variant = "interior",
}: {
  hero: Hero;
  variant?: "home" | "interior" | "compact";
}) {
  const item = (i: number) => ({
    initial: { opacity: 0, y: 18 },
    animate: { opacity: 1, y: 0 },
    transition: { duration: 0.8, ease, delay: 0.1 + i * 0.08 },
  });

  return (
    <section className={`hero hero--${variant}`}>
      <motion.div
        className="hero__media"
        initial={{ scale: 1.04 }}
        animate={{ scale: 1 }}
        transition={{ duration: 1.6, ease }}
      >
        <Media image={hero.image} priority sizes="100vw" />
      </motion.div>
      <div className="hero__overlay" aria-hidden="true" />
      <div className="container hero__content">
        <div className="hero__text">
          {hero.eyebrow && (
            <motion.p className="eyebrow" {...item(0)}>
              {hero.eyebrow}
            </motion.p>
          )}
          <motion.div {...item(1)}>
            <h1>{hero.title}</h1>
          </motion.div>
          <motion.p className="lead" {...item(2)}>
            {hero.text}
          </motion.p>
          {(hero.primaryCta || hero.secondaryCta) && (
            <motion.div className="btn-row" {...item(3)}>
              {hero.primaryCta && <Button cta={hero.primaryCta} />}
              {hero.secondaryCta && <Button cta={hero.secondaryCta} variant="secondary" />}
            </motion.div>
          )}
        </div>
      </div>
    </section>
  );
}
