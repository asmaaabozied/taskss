<template>
  <div class="min-h-[100dvh] w-full bg-[#040302] flex items-center justify-center sm:py-6 sm:px-4">
    <!-- Phone-size centered card on desktop, full viewport on mobile -->
    <main
      class="phone-card-shell relative w-full min-h-[100dvh] sm:min-h-[780px] sm:max-w-[420px] sm:rounded-[30px] sm:border sm:border-[#C8A24A]/35 flex flex-col overflow-hidden"
    >
      <!-- Hero Campus & Graduate Background Layer (shown on inner screens; start screen uses unified composite hero) -->
      <div
        v-if="screen !== 'start'"
        class="pointer-events-none absolute inset-x-0 top-0 h-[350px] overflow-hidden z-0"
      >
        <img
          src="/images/hero-campus-gold.png?v=2"
          alt=""
          class="w-full h-full object-cover object-top opacity-85 scale-[1.03]"
        />
        <div
          class="absolute inset-0 bg-gradient-to-b from-[#090807]/30 via-[#090807]/25 to-[#090807]"
        ></div>
        <div
          class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-[#090807] via-[#090807]/90 to-transparent"
        ></div>
      </div>

      <!-- Subtle radial ambient gold glow -->
      <div
        class="pointer-events-none absolute top-[18%] left-1/2 -translate-x-1/2 w-[320px] h-[220px] rounded-full bg-[#D4AF37]/10 blur-[70px] z-0"
      ></div>

      <!-- LOADING SURVEY FROM API -->
      <div
        v-if="loadingSurvey"
        class="relative z-10 flex-1 flex flex-col items-center justify-center px-6 text-center"
      >
        <BrandHeader />
        <div class="mt-8 w-12 h-12 rounded-full border-2 border-[#C8A24A]/25 border-t-[#F3D58D] animate-spin"></div>
        <p class="mt-4 text-sm text-[#D8C59B]">جاري تحميل الاستبيان...</p>
      </div>

      <!-- FETCH ERROR -->
      <div
        v-else-if="loadError"
        class="relative z-10 flex-1 flex flex-col items-center justify-center px-6 text-center"
      >
        <BrandHeader compact />
        <p class="mt-6 text-base font-bold text-red-300">{{ loadError }}</p>
        <button
          type="button"
          class="gold-cta-btn mt-5 w-full py-3.5 rounded-xl font-extrabold text-base cursor-pointer"
          @click="fetchSurvey"
        >
          إعادة المحاولة
        </button>
      </div>

      <!-- SCREEN FLOW -->
      <Transition name="fade-slide" mode="out-in" v-else>
        <!-- SCREEN 0: START / WELCOME SCREEN -->
        <section
          v-if="screen === 'start'"
          key="start"
          class="relative z-10 flex-1 flex flex-col justify-between overflow-hidden bg-[#0E0C0A]"
        >
          <div class="flex-1 flex flex-col items-center text-center">
            <!-- Unified Seamless Hero Composite (Logos + Graduate + University + Wattan Booth + Full Lit Floor & Robot) -->
            <div class="relative w-full overflow-hidden">
              <img
                src="/images/start-hero-composite.jpg?v=2"
                alt="مبادرة كشك وطن - إيمان"
                class="w-full h-auto block select-none"
              />
              <!-- Soft warm studio-floor feather (no sudden black cutoff; floor glow spreads naturally downward) -->
              <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-10 bg-gradient-to-t from-[#191511] via-[#191511]/45 to-transparent"
              ></div>
            </div>

            <!-- Warm Spreading Floor Shadow + Title Closer to Booth Floor + Royal Vision Box & CTA -->
            <div
              class="-mt-2.5 relative z-10 w-full px-5 pt-1 pb-3 flex flex-col items-center"
              style="background: radial-gradient(ellipse 92% 42% at 50% 0%, rgba(122, 102, 74, 0.34) 0%, rgba(28, 24, 19, 0.94) 48%, #0C0A08 100%);"
            >
              <h1
                class="inline-flex items-center justify-center gap-2.5 text-[23px] sm:text-[25px] leading-[1.25] font-extrabold text-white"
                style="text-shadow: 0 3px 16px rgba(0, 0, 0, 0.95), 0 1px 4px rgba(0, 0, 0, 0.9);"
              >
                <span>{{ (survey.title || 'مبادرة كشك وطن').replace(/🇯🇴/g, '').trim() }}</span>
                <svg
                  class="w-8 h-[20px] rounded-[3px] shadow-[0_3px_10px_rgba(0,0,0,0.8)] shrink-0"
                  viewBox="0 0 36 22"
                  aria-label="علم الأردن"
                  role="img"
                >
                  <rect width="36" height="7.34" y="0" fill="#0B0B0B" />
                  <rect width="36" height="7.34" y="7.33" fill="#FFFFFF" />
                  <rect width="36" height="7.34" y="14.66" fill="#007A3D" />
                  <polygon points="0,0 16.5,11 0,22" fill="#CE1126" />
                  <polygon
                    points="5.8,8.5 6.38,9.95 7.9,9.62 6.82,10.75 7.82,11.95 6.32,11.52 5.8,13.0 5.28,11.52 3.78,11.95 4.78,10.75 3.7,9.62 5.22,9.95"
                    fill="#FFFFFF"
                  />
                </svg>
              </h1>

              <div
                class="mt-2.5 w-full rounded-2xl bg-[#151310]/88 border border-[#D8B25C]/75 px-4 py-3.5 text-right space-y-2 shadow-[0_10px_30px_rgba(0,0,0,0.7)]"
              >
                <p
                  v-for="(para, pIdx) in introParagraphs"
                  :key="pIdx"
                  class="text-[13px] sm:text-[13.5px] leading-[1.72] text-[#F5ECD8]"
                >
                  {{ para }}
                </p>
              </div>

              <p class="mt-3 text-[13.5px] font-bold text-[#F5DA93] leading-snug">
                {{ survey.subtitle }}
              </p>

              <button
                type="button"
                class="gold-cta-btn mt-3.5 w-full py-3.5 rounded-xl font-extrabold text-[16px] cursor-pointer"
                @click="goToStudentInfo"
              >
                ابدأ الاستبيان
              </button>
            </div>
          </div>

          <JordanFooterWave class="relative z-10" />
        </section>

        <!-- SCREEN 1: STUDENT BASIC INFO (SECTION 1) -->
        <section
          v-else-if="screen === 'student_info'"
          key="student_info"
          class="relative z-10 flex-1 flex flex-col justify-between px-4 sm:px-5 pt-3 pb-4 h-[100dvh] sm:h-auto"
        >
          <div class="shrink-0">
            <div dir="ltr" class="flex items-center justify-between gap-3 mb-1">
              <button
                type="button"
                aria-label="العودة"
                class="w-8 h-8 rounded-full flex items-center justify-center text-[#F3D58D] hover:bg-[#D4AF37]/15 active:scale-95 transition cursor-pointer"
                @click="screen = 'start'"
              >
                <ArrowLeft class="w-5 h-5" />
              </button>

              <div class="flex-1 flex items-center justify-center gap-3 pr-2">
                <span class="text-xs font-bold tracking-wider text-[#F3D58D] tabular-nums">
                  1/{{ totalSteps }}
                </span>
                <div class="w-28 h-1.5 rounded-full bg-[#2A2216] overflow-hidden border border-[#C8A24A]/20">
                  <div
                    class="h-full rounded-full bg-gradient-to-r from-[#C89B3C] via-[#F3D58D] to-[#FFF0BE] transition-all duration-300"
                    :style="{ width: Math.round((1 / totalSteps) * 100) + '%' }"
                  ></div>
                </div>
              </div>

              <div class="w-8"></div>
            </div>

            <div class="text-center mt-1 mb-2">
              <span class="inline-block px-3 py-0.5 rounded-full bg-[#1C160C] border border-[#C8A24A]/35 text-[11px] font-bold text-[#F3D58D]">
                القسم الأول
              </span>
              <h2 class="mt-1.5 text-[18px] font-extrabold text-white">
                البيانات الأساسية للطالب
              </h2>
            </div>
          </div>

          <!-- Scrollable compact form fields -->
          <div class="flex-1 overflow-y-auto space-y-2.5 pl-0.5 min-h-0">
            <div>
              <label class="block text-[11.5px] font-bold text-[#E6D4AC] mb-1">اسم الطالب الرباعي *</label>
              <input
                v-model.trim="student.student_name"
                type="text"
                placeholder="مثال: أحمد محمود عبدالله الزعبي"
                class="w-full rounded-xl bg-[#0E0C0A]/90 border border-[#B08A3F]/75 focus:border-[#F5DA93] focus:outline-none px-3.5 py-2.5 text-[13.5px] text-white placeholder-[#7F7054]"
              />
            </div>

            <div class="grid grid-cols-2 gap-2.5">
              <div>
                <label class="block text-[11.5px] font-bold text-[#E6D4AC] mb-1">الرقم الجامعي *</label>
                <input
                  v-model.trim="student.university_id"
                  type="text"
                  placeholder="مثال: 202210489"
                  class="w-full rounded-xl bg-[#0E0C0A]/90 border border-[#B08A3F]/75 focus:border-[#F5DA93] focus:outline-none px-3 py-2.5 text-[13.5px] text-white placeholder-[#7F7054]"
                />
              </div>

              <div>
                <label class="block text-[11.5px] font-bold text-[#E6D4AC] mb-1">رقم الهاتف *</label>
                <input
                  v-model.trim="student.phone"
                  type="tel"
                  dir="ltr"
                  placeholder="079XXXXXXX"
                  class="w-full rounded-xl bg-[#0E0C0A]/90 border border-[#B08A3F]/75 focus:border-[#F5DA93] focus:outline-none px-3 py-2.5 text-[13.5px] text-white text-right placeholder-[#7F7054]"
                />
              </div>
            </div>

            <div>
              <label class="block text-[11.5px] font-bold text-[#E6D4AC] mb-1">اسم الجامعة *</label>
              <select
                v-model="selectedUniversity"
                class="w-full rounded-xl bg-[#0E0C0A]/95 border border-[#B08A3F]/75 focus:border-[#F5DA93] focus:outline-none px-3 py-2.5 text-[13.5px] text-white"
              >
                <option value="" disabled>اختر الجامعة...</option>
                <option v-for="u in jordanUniversities" :key="u" :value="u">{{ u }}</option>
                <option value="__other__">جامعة أخرى (يرجى الكتابة)</option>
              </select>
              <input
                v-if="selectedUniversity === '__other__'"
                v-model.trim="customUniversity"
                type="text"
                placeholder="اكتب اسم الجامعة..."
                class="mt-2 w-full rounded-xl bg-[#0E0C0A]/90 border border-[#F5DA93]/75 focus:border-[#F5DA93] focus:outline-none px-3.5 py-2 text-[13.5px] text-white placeholder-[#7F7054]"
              />
            </div>

            <div>
              <label class="block text-[11.5px] font-bold text-[#E6D4AC] mb-1">الكلية والتخصص *</label>
              <input
                v-model.trim="student.faculty_major"
                type="text"
                placeholder="مثال: تكنولوجيا المعلومات - علم الحاسوب"
                class="w-full rounded-xl bg-[#0E0C0A]/90 border border-[#B08A3F]/75 focus:border-[#F5DA93] focus:outline-none px-3.5 py-2.5 text-[13.5px] text-white placeholder-[#7F7054]"
              />
            </div>

            <div>
              <label class="block text-[11.5px] font-bold text-[#E6D4AC] mb-1">السنة الدراسية *</label>
              <div class="grid grid-cols-3 gap-1.5">
                <button
                  v-for="yr in academicYears"
                  :key="yr"
                  type="button"
                  class="py-2 px-2 rounded-lg text-[12px] font-bold border transition cursor-pointer"
                  :class="
                    student.academic_year === yr
                      ? 'bg-[#D4AF37]/25 border-[#F5DA93] text-[#FFF4D2]'
                      : 'bg-[#0E0C0A]/85 border-[#B08A3F]/55 text-white/85 hover:border-[#E5BE67]'
                  "
                  @click="student.academic_year = yr"
                >
                  {{ yr }}
                </button>
              </div>
            </div>

            <div>
              <label class="block text-[11.5px] font-bold text-[#E6D4AC] mb-1">البريد الإلكتروني *</label>
              <input
                v-model.trim="student.email"
                type="email"
                dir="ltr"
                placeholder="name@university.edu.jo"
                class="w-full rounded-xl bg-[#0E0C0A]/90 border border-[#B08A3F]/75 focus:border-[#F5DA93] focus:outline-none px-3.5 py-2.5 text-[13.5px] text-white text-right placeholder-[#7F7054]"
              />
            </div>

            <p
              v-if="stepError"
              class="text-center text-xs font-semibold text-amber-300 bg-amber-950/50 border border-amber-500/35 rounded-lg py-1.5 px-3"
            >
              {{ stepError }}
            </p>
          </div>

          <div class="pt-3 shrink-0">
            <button
              type="button"
              :disabled="!isStudentInfoValid"
              class="gold-cta-btn w-full py-3 rounded-xl font-extrabold text-[16px] cursor-pointer"
              @click="submitStudentInfo"
            >
              التالي
            </button>
          </div>
        </section>

        <!-- QUESTION SCREENS (SECTIONS 2..6) -->
        <section
          v-else-if="screen === 'question' && currentQuestion"
          :key="'q-' + currentQuestion.id"
          class="relative z-10 flex-1 flex flex-col justify-between px-4 sm:px-5 pt-3 pb-4 h-[100dvh] sm:h-auto"
        >
          <div class="shrink-0">
            <!-- Top Navigation & Progress Bar -->
            <div dir="ltr" class="flex items-center justify-between gap-3 mb-1">
              <button
                type="button"
                aria-label="العودة"
                class="w-8 h-8 rounded-full flex items-center justify-center text-[#F3D58D] hover:bg-[#D4AF37]/15 active:scale-95 transition cursor-pointer"
                @click="goBack"
              >
                <ArrowLeft class="w-5 h-5" />
              </button>

              <div class="flex-1 flex items-center justify-center gap-3 pr-2">
                <span class="text-xs font-bold tracking-wider text-[#F3D58D] tabular-nums">
                  {{ currentIndex + 2 }}/{{ totalSteps }}
                </span>
                <div class="w-28 h-1.5 rounded-full bg-[#2A2216] overflow-hidden border border-[#C8A24A]/20">
                  <div
                    class="h-full rounded-full bg-gradient-to-r from-[#C89B3C] via-[#F3D58D] to-[#FFF0BE] transition-all duration-300"
                    :style="{ width: progressPercent + '%' }"
                  ></div>
                </div>
              </div>

              <div class="w-8"></div>
            </div>

            <BrandHeader compact />

            <div v-if="currentQuestion.section" class="text-center mt-1">
              <span class="inline-block px-3 py-0.5 rounded-full bg-[#1C160C] border border-[#C8A24A]/35 text-[11px] font-bold text-[#F3D58D]">
                {{ currentQuestion.section }}
              </span>
            </div>
          </div>

          <!-- Question & Options / Textarea -->
          <div class="flex-1 flex flex-col justify-center mt-1.5 min-h-0">
            <h2 class="text-[16.5px] sm:text-[17.5px] font-bold text-white text-center leading-snug px-1 mb-1.5 drop-shadow-[0_2px_8px_rgba(0,0,0,0.85)] shrink-0">
              {{ currentQuestion.text }}
            </h2>

            <p
              v-if="currentQuestion.type === 'multiple_choice'"
              class="text-center text-[11.5px] font-semibold text-[#D6BE88] mb-2 shrink-0"
            >
              يمكنك اختيار أكثر من إجابة
            </p>
            <div v-else class="mb-2 shrink-0"></div>

            <!-- Single-Choice Options -->
            <div
              v-if="currentQuestion.type === 'single_choice'"
              class="flex flex-col gap-2 overflow-y-auto min-h-0 pl-0.5"
              role="radiogroup"
              :aria-label="currentQuestion.text"
            >
              <button
                v-for="opt in currentQuestion.options"
                :key="opt.id"
                type="button"
                role="radio"
                :aria-checked="selectedOptionId(currentQuestion.id) === opt.id"
                class="option-pill relative w-full py-2.5 px-3.5 rounded-xl flex items-center justify-start gap-3 cursor-pointer text-right shrink-0"
                :class="{
                  'option-pill-selected': selectedOptionId(currentQuestion.id) === opt.id,
                }"
                @click="selectSingleOption(currentQuestion.id, opt.id)"
              >
                <span
                  class="w-[18px] h-[18px] rounded-full border-2 flex items-center justify-center shrink-0 transition-all"
                  :class="
                    selectedOptionId(currentQuestion.id) === opt.id
                      ? 'border-[#F5DA93] bg-[#F5DA93]/15'
                      : 'border-[#C8A24A]/85'
                  "
                >
                  <span
                    v-if="selectedOptionId(currentQuestion.id) === opt.id"
                    class="w-2.5 h-2.5 rounded-full bg-[#F5DA93] shadow-[0_0_8px_#F5DA93]"
                  ></span>
                </span>

                <span
                  class="flex-1 text-right text-[14px] sm:text-[14.5px] font-semibold leading-snug"
                  :class="
                    selectedOptionId(currentQuestion.id) === opt.id
                      ? 'text-[#FFF4D2]'
                      : 'text-white/95'
                  "
                >
                  {{ opt.label }}
                </span>
              </button>

              <!-- Inline "أخرى، يرجى التوضيح" input -->
              <div v-if="shouldShowOtherInput(currentQuestion)" class="pt-1 shrink-0">
                <input
                  v-model.trim="answers[currentQuestion.id].other_text"
                  type="text"
                  maxlength="500"
                  placeholder="يرجى التوضيح هنا..."
                  class="w-full rounded-xl bg-[#0E0C0A]/95 border border-[#F5DA93]/80 focus:border-[#FFF0BE] focus:outline-none px-3.5 py-2.5 text-[13.5px] text-white placeholder-[#8D7D5E]"
                />
              </div>
            </div>

            <!-- Multiple-Choice Options (Checkboxes) -->
            <div
              v-else-if="currentQuestion.type === 'multiple_choice'"
              class="flex flex-col gap-1.5 overflow-y-auto min-h-0 pl-0.5 max-h-[340px]"
              role="group"
              :aria-label="currentQuestion.text"
            >
              <button
                v-for="opt in currentQuestion.options"
                :key="opt.id"
                type="button"
                role="checkbox"
                :aria-checked="isMultiSelected(currentQuestion.id, opt.id)"
                class="option-pill relative w-full py-2 px-3.5 rounded-xl flex items-center justify-start gap-3 cursor-pointer text-right shrink-0"
                :class="{
                  'option-pill-selected': isMultiSelected(currentQuestion.id, opt.id),
                }"
                @click="toggleMultiOption(currentQuestion.id, opt.id)"
              >
                <span
                  class="w-[18px] h-[18px] rounded-[5px] border-2 flex items-center justify-center shrink-0 transition-all"
                  :class="
                    isMultiSelected(currentQuestion.id, opt.id)
                      ? 'border-[#F5DA93] bg-[#F5DA93] text-[#140E04]'
                      : 'border-[#C8A24A]/85 bg-transparent'
                  "
                >
                  <Check
                    v-if="isMultiSelected(currentQuestion.id, opt.id)"
                    class="w-3.5 h-3.5"
                    :stroke-width="3"
                  />
                </span>

                <span
                  class="flex-1 text-right text-[13.5px] sm:text-[14px] font-semibold leading-snug"
                  :class="
                    isMultiSelected(currentQuestion.id, opt.id)
                      ? 'text-[#FFF4D2]'
                      : 'text-white/95'
                  "
                >
                  {{ opt.label }}
                </span>
              </button>

              <!-- Inline "أخرى، يرجى التوضيح" input -->
              <div v-if="shouldShowOtherInput(currentQuestion)" class="pt-1 shrink-0">
                <input
                  v-model.trim="answers[currentQuestion.id].other_text"
                  type="text"
                  maxlength="500"
                  placeholder="يرجى التوضيح هنا..."
                  class="w-full rounded-xl bg-[#0E0C0A]/95 border border-[#F5DA93]/80 focus:border-[#FFF0BE] focus:outline-none px-3.5 py-2.5 text-[13.5px] text-white placeholder-[#8D7D5E]"
                />
              </div>
            </div>

            <!-- Free Text Input -->
            <div v-else class="flex flex-col">
              <textarea
                v-model="answers[currentQuestion.id].text_answer"
                rows="4"
                maxlength="2000"
                placeholder="اكتب ملاحظاتك أو الخدمات التي تتوقعها هنا..."
                class="w-full rounded-xl bg-[#0E0C0A]/88 border border-[#B08A3F]/80 focus:border-[#F5DA93] focus:outline-none focus:ring-2 focus:ring-[#E5BE67]/25 px-4 py-3 text-[14.5px] text-white placeholder-[#8D7D5E] leading-relaxed resize-none transition"
              ></textarea>
              <div class="mt-1.5 flex items-center justify-between text-xs text-[#9C8B68]">
                <span>اختياري — يسعدنا سماع اقتراحاتك</span>
                <span class="tabular-nums">
                  {{ (answers[currentQuestion.id]?.text_answer || '').length }} / 2000
                </span>
              </div>
            </div>

            <p
              v-if="stepError"
              class="mt-2 text-center text-xs font-semibold text-amber-300 bg-amber-950/50 border border-amber-500/35 rounded-lg py-1.5 px-3 shrink-0"
            >
              {{ stepError }}
            </p>
          </div>

          <!-- Always-visible Bottom Primary Action Button -->
          <div class="pt-3 shrink-0">
            <button
              type="button"
              :disabled="!canProceed"
              class="gold-cta-btn w-full py-3 rounded-xl font-extrabold text-[16px] cursor-pointer"
              @click="goNext"
            >
              التالي
            </button>
          </div>
        </section>

        <!-- FINAL STEP: SECTION 7 — CONSENT & SUBMIT -->
        <section
          v-else-if="screen === 'consent'"
          key="consent"
          class="relative z-10 flex-1 flex flex-col justify-between px-4 sm:px-5 pt-3 pb-4"
        >
          <div class="shrink-0">
            <div dir="ltr" class="flex items-center justify-between gap-3 mb-1">
              <button
                type="button"
                aria-label="العودة"
                class="w-8 h-8 rounded-full flex items-center justify-center text-[#F3D58D] hover:bg-[#D4AF37]/15 active:scale-95 transition cursor-pointer"
                @click="screen = 'question'; currentIndex = totalQuestions - 1"
              >
                <ArrowLeft class="w-5 h-5" />
              </button>

              <div class="flex-1 flex items-center justify-center gap-3 pr-2">
                <span class="text-xs font-bold tracking-wider text-[#F3D58D] tabular-nums">
                  {{ totalSteps }}/{{ totalSteps }}
                </span>
                <div class="w-28 h-1.5 rounded-full bg-[#2A2216] overflow-hidden border border-[#C8A24A]/20">
                  <div class="h-full rounded-full bg-gradient-to-r from-[#C89B3C] via-[#F3D58D] to-[#FFF0BE] w-full"></div>
                </div>
              </div>

              <div class="w-8"></div>
            </div>

            <BrandHeader compact />
          </div>

          <div class="flex-1 flex flex-col justify-center px-1 min-h-0">
            <div class="text-center mb-2.5 shrink-0">
              <span class="inline-block px-3 py-0.5 rounded-full bg-[#1C160C] border border-[#C8A24A]/35 text-[11px] font-bold text-[#F3D58D]">
                الخطوة الأخيرة
              </span>
              <h2 class="mt-1.5 text-[19px] font-extrabold text-white">
                الموافقة على استخدام البيانات
              </h2>
            </div>

            <!-- Student summary pill -->
            <div class="rounded-2xl bg-[#120E09]/90 border border-[#C8A24A]/25 p-3 mb-2.5 text-right text-xs space-y-0.5 shrink-0">
              <p class="font-bold text-[#F5DA93]">{{ student.student_name }}</p>
              <p class="text-[#CFC0A0]">{{ resolvedUniversityName }} — {{ student.faculty_major }}</p>
              <p class="text-[#A89673]" dir="ltr">{{ student.email }} • {{ student.phone }}</p>
            </div>

            <!-- Official Consent Text -->
            <div class="rounded-2xl bg-[#0E0B08]/90 border border-[#C8A24A]/30 p-3.5 mb-3 text-right space-y-2.5 text-[12px] sm:text-[12.5px] leading-[1.7] text-[#EDE3CC] overflow-y-auto max-h-[210px]">
              <p>
                أوافق على قيام مبادرة كشك وطن بجمع واستخدام البيانات والمعلومات التي قمت بإدخالها في هذا الاستبيان، وذلك لأغراض المبادرة فقط، بما يشمل دراسة احتياجات الطلبة، وتطوير البرامج والدورات التدريبية، والتأهيل المهني، والتواصل معي بشأن الفرص التدريبية والتشغيلية والخدمات التي تقدمها المبادرة.
              </p>
              <p>
                كما أوافق على حفظ بياناتي واستخدامها ضمن نطاق أهداف المبادرة، مع الالتزام بالمحافظة على سريتها وعدم استخدامها لأغراض خارج نطاقها أو مشاركتها مع أي جهة إلا وفق موافقتي أو ما يسمح به القانون.
              </p>
            </div>

            <!-- Consent Toggle Card -->
            <button
              type="button"
              role="checkbox"
              :aria-checked="consentAccepted"
              class="option-pill w-full p-3.5 rounded-xl flex items-center justify-start gap-3 text-right cursor-pointer shrink-0"
              :class="{ 'option-pill-selected': consentAccepted }"
              @click="consentAccepted = !consentAccepted; stepError = ''"
            >
              <span
                class="w-5 h-5 rounded-[6px] border-2 flex items-center justify-center shrink-0 transition-all"
                :class="
                  consentAccepted
                    ? 'border-[#F5DA93] bg-[#F5DA93] text-[#140E04]'
                    : 'border-[#C8A24A]/85'
                "
              >
                <Check v-if="consentAccepted" class="w-3.5 h-3.5" :stroke-width="3" />
              </span>
              <span class="text-[13px] leading-snug font-bold text-[#F6ECDA]">
                قرأت النص أعلاه وأوافق على استخدام وحفظ بياناتي لأغراض مبادرة كشك وطن.
              </span>
            </button>

            <p
              v-if="stepError"
              class="mt-3 text-center text-xs font-semibold text-amber-300 bg-amber-950/50 border border-amber-500/35 rounded-lg py-2 px-3"
            >
              {{ stepError }}
            </p>
          </div>

          <div class="pt-3 shrink-0">
            <button
              type="button"
              :disabled="!consentAccepted"
              class="gold-cta-btn w-full py-3.5 rounded-xl font-extrabold text-[16px] cursor-pointer"
              @click="submitSurvey"
            >
              إرسال الاستبيان
            </button>
          </div>
        </section>

        <!-- ANALYZING DATA LOADING SCREEN -->
        <section
          v-else-if="screen === 'analyzing'"
          key="analyzing"
          class="relative z-10 flex-1 flex flex-col justify-between"
        >
          <div class="flex-1 flex flex-col items-center justify-center px-8 pt-6 pb-4 text-center">
            <BrandHeader compact />

            <div class="mt-7 relative w-20 h-20 flex items-center justify-center">
              <div class="absolute inset-0 rounded-full border-[4px] border-[#3A2D18]"></div>
              <div
                class="absolute inset-0 rounded-full border-[4px] border-transparent border-t-[#F5DA93] border-r-[#C89B3C] animate-spin"
                style="animation-duration: 1.05s"
              ></div>
              <div class="w-10 h-10 rounded-full bg-[#D4AF37]/10 blur-md"></div>
            </div>

            <h2 class="mt-6 text-[22px] font-extrabold text-white">
              جاري حفظ وتحليل بياناتك...
            </h2>
            <p class="mt-2 text-sm text-[#D6C296]">
              يرجى الانتظار لحظة
            </p>

            <div class="mt-7 w-full max-w-[260px] h-1.5 rounded-full bg-[#241D13] overflow-hidden border border-[#C8A24A]/20">
              <div
                class="h-full rounded-full bg-gradient-to-l from-[#FFF0BE] via-[#E5BE67] to-[#B8862D] transition-all duration-300"
                :style="{ width: analyzeProgress + '%' }"
              ></div>
            </div>
          </div>

          <JordanFooterWave />
        </section>

        <!-- THANK YOU / REGISTRATION CONFIRMATION SCREEN -->
        <section
          v-else-if="screen === 'thankyou'"
          key="thankyou"
          class="relative z-10 flex-1 flex flex-col justify-between"
        >
          <div class="flex-1 flex flex-col items-center justify-center px-6 pt-5 pb-4 text-center">
            <BrandHeader compact />

            <div
              class="mt-5 w-18 h-18 rounded-full border-[3px] border-[#E8C56E] bg-[#D4AF37]/10 flex items-center justify-center shadow-[0_0_32px_rgba(229,190,103,0.28)]"
            >
              <Check class="w-9 h-9 text-[#F5DA93]" :stroke-width="2.75" />
            </div>

            <h2 class="mt-4 text-[26px] font-extrabold text-white">
              شكراً لك{{ confirmationData?.student_name ? '، ' + confirmationData.student_name.split(' ')[0] : '' }}!
            </h2>
            <p class="mt-2 text-[14px] leading-relaxed text-[#DFCFA8] max-w-[300px]">
              تم استلام تسجيلك وإجاباتك بنجاح في مبادرة كشك وطن، وسنتواصل معك بشأن الدورات والفرص التدريبية والتشغيلية المناسبة.
            </p>

            <!-- Confirmation Reference Card -->
            <div
              v-if="confirmationData?.confirmation_code"
              class="mt-4 w-full rounded-2xl bg-[#16120B] border border-[#C8A24A]/40 px-4 py-3 text-center"
            >
              <p class="text-[11px] text-[#B8A682]">رمز تأكيد التسجيل</p>
              <p class="mt-0.5 text-lg font-extrabold tracking-widest text-[#F5DA93] tabular-nums" dir="ltr">
                {{ confirmationData.confirmation_code }}
              </p>
              <p v-if="confirmationData.email" class="mt-1 text-[11px] text-[#9E8E6D]">
                بيانات التواصل المسجلة: {{ confirmationData.email }}
              </p>
            </div>

            <button
              type="button"
              class="gold-cta-btn mt-6 w-full py-3.5 rounded-xl font-extrabold text-[16px] cursor-pointer"
              @click="resetToStart"
            >
              العودة إلى الرئيسية
            </button>
          </div>

          <JordanFooterWave />
        </section>
      </Transition>
    </main>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import { ArrowLeft, Check } from 'lucide-vue-next';
import BrandHeader from '../components/BrandHeader.vue';
import JordanFooterWave from '../components/JordanFooterWave.vue';

const jordanUniversities = [
  'الجامعة الأردنية',
  'جامعة العلوم والتكنولوجيا الأردنية',
  'جامعة اليرموك',
  'الجامعة الهاشمية',
  'جامعة البلقاء التطبيقية',
  'جامعة مؤتة',
  'جامعة آل البيت',
  'جامعة الحسين بن طلال',
  'جامعة الطفيلة التقنية',
  'الجامعة الألمانية الأردنية',
  'جامعة الأميرة سمية للتكنولوجيا',
  'جامعة العلوم الإسلامية العالمية',
  'جامعة عمان الأهلية',
  'جامعة البترا',
  'جامعة الشرق الأوسط',
  'جامعة فيلادلفيا',
  'جامعة الإسراء',
  'جامعة الزيتونة الأردنية',
  'جامعة الزرقاء',
  'جامعة جدارا',
  'جامعة إربد الأهلية',
  'جامعة عجلون الوطنية',
  'جامعة العقبة للتكنولوجيا',
  'جامعة الحسين التقنية',
];

const academicYears = [
  'سنة أولى',
  'سنة ثانية',
  'سنة ثالثة',
  'سنة رابعة',
  'سنة خامسة+',
  'دراسات عليا',
];

const loadingSurvey = ref(true);
const loadError = ref('');
const survey = ref(null);

// 'start' | 'student_info' | 'question' | 'consent' | 'analyzing' | 'thankyou'
const screen = ref('start');
const currentIndex = ref(0);
const stepError = ref('');
const analyzeProgress = ref(15);
const consentAccepted = ref(false);
const confirmationData = ref(null);

const selectedUniversity = ref('');
const customUniversity = ref('');

const student = reactive({
  student_name: '',
  university_id: '',
  faculty_major: '',
  academic_year: '',
  phone: '',
  email: '',
});

// Answers map keyed by question.id -> { option_id: number|null, option_ids: number[], text_answer: string, other_text: string }
const answers = reactive({});

const introParagraphs = computed(() => {
  const desc = survey.value?.description || '';
  return desc.split(/\n\s*\n/).map((p) => p.trim()).filter(Boolean);
});

const resolvedUniversityName = computed(() => {
  if (selectedUniversity.value === '__other__') {
    return customUniversity.value.trim();
  }
  return selectedUniversity.value.trim();
});

const isStudentInfoValid = computed(() => {
  const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(student.email);
  return (
    student.student_name.length >= 3 &&
    student.university_id.length >= 2 &&
    resolvedUniversityName.value.length >= 2 &&
    student.faculty_major.length >= 2 &&
    student.academic_year.length >= 2 &&
    student.phone.length >= 7 &&
    emailOk
  );
});

const totalQuestions = computed(() => survey.value?.questions?.length || 0);
// +2 for Student Info (step 1) and Consent (final step)
const totalSteps = computed(() => totalQuestions.value + 2);
const currentQuestion = computed(() => survey.value?.questions?.[currentIndex.value] || null);
const isLastQuestion = computed(() => currentIndex.value === totalQuestions.value - 1);

const canProceed = computed(() => {
  const q = currentQuestion.value;
  if (!q) return false;
  if (!q.is_required) return true;
  if (q.type === 'single_choice') {
    return Boolean(answers[q.id]?.option_id);
  }
  if (q.type === 'multiple_choice') {
    return (answers[q.id]?.option_ids?.length || 0) > 0;
  }
  return Boolean((answers[q.id]?.text_answer || '').trim());
});

const progressPercent = computed(() => {
  if (!totalSteps.value) return 0;
  return Math.round(((currentIndex.value + 2) / totalSteps.value) * 100);
});

function initAnswers(questions) {
  for (const q of questions) {
    answers[q.id] = {
      option_id: null,
      option_ids: [],
      text_answer: '',
      other_text: '',
    };
  }
}

async function fetchSurvey() {
  loadingSurvey.value = true;
  loadError.value = '';
  try {
    const res = await fetch('/v1/survey', {
      headers: { Accept: 'application/json' },
    });
    if (!res.ok) {
      throw new Error('تعذر تحميل الاستبيان من الخادم.');
    }
    const data = await res.json();
    survey.value = data;
    initAnswers(data.questions || []);
  } catch (err) {
    loadError.value = err?.message || 'حدث خطأ أثناء تحميل الاستبيان.';
  } finally {
    loadingSurvey.value = false;
  }
}

function goToStudentInfo() {
  stepError.value = '';
  screen.value = 'student_info';
}

function submitStudentInfo() {
  if (!isStudentInfoValid.value) {
    stepError.value = 'يرجى استكمال جميع البيانات الأساسية بشكل صحيح.';
    return;
  }
  stepError.value = '';
  currentIndex.value = 0;
  screen.value = 'question';
}

function selectedOptionId(questionId) {
  return answers[questionId]?.option_id ?? null;
}

function selectSingleOption(questionId, optionId) {
  if (!answers[questionId]) {
    answers[questionId] = { option_id: null, option_ids: [], text_answer: '', other_text: '' };
  }
  answers[questionId].option_id = optionId;
  stepError.value = '';
}

function isMultiSelected(questionId, optionId) {
  return (answers[questionId]?.option_ids || []).includes(optionId);
}

function toggleMultiOption(questionId, optionId) {
  if (!answers[questionId]) {
    answers[questionId] = { option_id: null, option_ids: [], text_answer: '', other_text: '' };
  }
  const list = answers[questionId].option_ids;
  const idx = list.indexOf(optionId);
  if (idx >= 0) {
    list.splice(idx, 1);
  } else {
    list.push(optionId);
  }
  stepError.value = '';
}

function shouldShowOtherInput(question) {
  if (!question?.allow_other) return false;
  const otherOpts = (question.options || []).filter((o) => o.label.includes('أخرى')).map((o) => o.id);
  if (!otherOpts.length) return false;
  if (question.type === 'multiple_choice') {
    return (answers[question.id]?.option_ids || []).some((id) => otherOpts.includes(id));
  }
  return otherOpts.includes(answers[question.id]?.option_id);
}

function goBack() {
  stepError.value = '';
  if (currentIndex.value === 0) {
    screen.value = 'student_info';
  } else {
    currentIndex.value -= 1;
  }
}

function goNext() {
  if (!canProceed.value) {
    stepError.value = 'يرجى اختيار إجابة واحدة على الأقل للمتابعة.';
    return;
  }
  stepError.value = '';
  if (isLastQuestion.value) {
    screen.value = 'consent';
  } else {
    currentIndex.value += 1;
  }
}

async function submitSurvey() {
  stepError.value = '';

  if (!consentAccepted.value) {
    stepError.value = 'يرجى الموافقة على استخدام البيانات والتواصل لإتمام التسجيل.';
    return;
  }

  screen.value = 'analyzing';
  analyzeProgress.value = 18;

  const progressTimer = setInterval(() => {
    if (analyzeProgress.value < 90) {
      analyzeProgress.value = Math.min(90, analyzeProgress.value + 14);
    }
  }, 240);

  const payload = {
    survey_id: survey.value.id,
    student: {
      student_name: student.student_name,
      university_id: student.university_id,
      university_name: resolvedUniversityName.value,
      faculty_major: student.faculty_major,
      academic_year: student.academic_year,
      phone: student.phone,
      email: student.email,
    },
    consent_accepted: consentAccepted.value,
    answers: survey.value.questions.map((q) => ({
      question_id: q.id,
      option_id: q.type === 'single_choice' ? answers[q.id]?.option_id ?? null : null,
      option_ids: q.type === 'multiple_choice' ? answers[q.id]?.option_ids || [] : [],
      text_answer: q.type === 'text' ? (answers[q.id]?.text_answer || '').trim() || null : null,
      other_text: shouldShowOtherInput(q) ? (answers[q.id]?.other_text || '').trim() || null : null,
    })),
  };

  try {
    const startedAt = Date.now();
    const res = await fetch('/v1/responses', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(payload),
    });

    const data = await res.json().catch(() => ({}));

    if (!res.ok) {
      const firstValidationErr = data?.errors
        ? Object.values(data.errors).flat()[0]
        : null;
      throw new Error(firstValidationErr || data?.message || 'تعذر حفظ الإجابات. يرجى المحاولة مجدداً.');
    }

    const elapsed = Date.now() - startedAt;
    const minDelay = 1200;
    if (elapsed < minDelay) {
      await new Promise((r) => setTimeout(r, minDelay - elapsed));
    }

    confirmationData.value = data;
    analyzeProgress.value = 100;
    clearInterval(progressTimer);
    await new Promise((r) => setTimeout(r, 200));
    screen.value = 'thankyou';
  } catch (err) {
    clearInterval(progressTimer);
    screen.value = 'consent';
    stepError.value = err?.message || 'حدث خطأ أثناء إرسال الإجابات.';
  }
}

function resetToStart() {
  if (survey.value?.questions) {
    initAnswers(survey.value.questions);
  }
  student.student_name = '';
  student.university_id = '';
  student.faculty_major = '';
  student.academic_year = '';
  student.phone = '';
  student.email = '';
  selectedUniversity.value = '';
  customUniversity.value = '';
  consentAccepted.value = false;
  confirmationData.value = null;
  currentIndex.value = 0;
  stepError.value = '';
  screen.value = 'start';
}

onMounted(fetchSurvey);
</script>
