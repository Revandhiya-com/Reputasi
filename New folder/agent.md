# AI Agent Skills & Workflow Orchestration (agent.md)

Welcome! This document provides global configuration, directory mappings, and operational guidelines for the **Agent Skills** framework integrated into **Antigravity**. It allows the agent to act with the discipline, structured workflows, and validation gates of a senior software engineer.

---

## 📂 Global Directories

The agent-skills repository has been cloned and is configured globally in the following locations:

*   **Global Repository Folder:** `C:\Users\LOQ\.gemini\antigravity\agent-skills`
*   **Global Skills Library:** `C:\Users\LOQ\.gemini\skills`
*   **Global Slash Commands:** `C:\Users\LOQ\.gemini\commands`

Each individual skill is stored in its own folder containing a `SKILL.md` file.

---

## ⚡ The 7 Development Slash Commands & Workflows

These workflows are mapped to slash commands (or direct intents). Whenever you initiate these phases, the agent will follow these structured skills:

| Phase / Command | Skill Target | Purpose & Trigger | Local Skill Directory |
| :--- | :--- | :--- | :--- |
| **`/spec`** | `spec-driven-development` | Creates specs before coding. Use when starting a new project, feature, or significant architectural change. | `C:\Users\LOQ\.gemini\skills\spec-driven-development` |
| **`/planning`** | `planning-and-task-breakdown` | Breaks down high-level requirements or plans into concrete, implementable, and verifiable tasks. | `C:\Users\LOQ\.gemini\skills\planning-and-task-breakdown` |
| **`/build`** | `incremental-implementation` | Implements coding changes in safe, incremental slices. Builds one task at a time, verifying at each step. | `C:\Users\LOQ\.gemini\skills\incremental-implementation` |
| **`/test`** | `test-driven-development` | Enforces red-green-refactor loop. Write tests, verify failure, write implementation, pass tests, refactor. | `C:\Users\LOQ\.gemini\skills\test-driven-development` |
| **`/review`** | `code-review-and-quality` | Performs a 5-axis code review (logic, security, performance, style, maintainability) before shipping. | `C:\Users\LOQ\.gemini\skills\code-review-and-quality` |
| **`/code-simplify`** | `code-simplification` | Reduces code complexity, refactors messy logic, and increases maintainability without changing external behavior. | `C:\Users\LOQ\.gemini\skills\code-simplification` |
| **`/ship`** | `shipping-and-launch` | Coordinates pre-launch checklist, running automated tests, lint checks, and executing parallel reviews before merge. | `C:\Users\LOQ\.gemini\skills\shipping-and-launch` |

---

## 🛠️ Complete Skill Reference Index

Here is the full directory path for every specialized skill in the library:

1.  **Spec-Driven Development**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\spec-driven-development`
    *   *Description:* Ensures objective, boundaries, style, and success criteria are written down before coding.
2.  **Planning and Task Breakdown**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\planning-and-task-breakdown`
    *   *Description:* Breaks features into independent, verifiable steps with explicit boundaries.
3.  **Incremental Implementation**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\incremental-implementation`
    *   *Description:* Small, structured code changes that keep the system working and testable at all times.
4.  **Test-Driven Development**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\test-driven-development`
    *   *Description:* Writing structured tests before the code to define exact functionality.
5.  **Code Review and Quality**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\code-review-and-quality`
    *   *Description:* Systematic evaluation of logic, security, performance, structure, and style.
6.  **Code Simplification**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\code-simplification`
    *   *Description:* Eliminating technical debt, reducing complexity, and keeping code clear and boring.
7.  **Shipping and Launch**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\shipping-and-launch`
    *   *Description:* Deploying changes with automated checks and verification protocols.
8.  **Security and Hardening**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\security-and-hardening`
    *   *Description:* Reviewing code against OWASP Top 10, sanitizing inputs, securing queries, and preventing leaks.
9.  **Performance Optimization**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\performance-optimization`
    *   *Description:* Identifying bottlenecks, queries, DOM paints, caching issues, and improving response times.
10. **API and Interface Design**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\api-and-interface-design`
    *   *Description:* Creating structured, documented, versioned, and clean API endpoints.
11. **Frontend UI Engineering**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\frontend-ui-engineering`
    *   *Description:* Designing modern, semantic, accessible (a11y), responsive, and aesthetically stunning UIs.
12. **Debugging and Error Recovery**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\debugging-and-error-recovery`
    *   *Description:* Systematically isolating root causes of failures, analyzing error logs, and verifying fixes.
13. **Browser Testing with DevTools**
    *   *Path:* `C:\Users\LOQ\.gemini\skills\browser-testing-with-devtools`
    *   *Description:* Using Chrome DevTools / Playwright tools to inspect, click, and visually verify UI behaviors.

---

## 🤖 Rules for Antigravity Agent

Whenever this agent is active in **any workspace**:
1.  **Automatic Discovery:** The agent must inspect if `agent.md` is present in the workspace root or the user home directory.
2.  **Strict Lifecycle Gates:** The agent must force the human engineer to go through the `/spec` and `/planning` gates before starting code implementation for complex tasks.
3.  **On-Demand Skill Loading:** When the user runs a command (e.g. `/spec`) or requests a task matching any of the skills above, the agent must load the corresponding `SKILL.md` from the global directory `C:\Users\LOQ\.gemini\skills` and follow its instructions exactly.
4.  **No Corner-Cutting:** The agent must never make "lazy assumptions" or skip verification steps. Every phase must terminate with explicit, testable, or visual evidence.
