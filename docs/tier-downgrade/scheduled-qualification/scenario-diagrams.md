# Scheduled qualification scenario diagrams

Diagrams show the executable decision path and current evidence boundary. Each scenario has a separate flowchart.

## SQ-001 — Existing customer when policy activates

```mermaid
flowchart TD
    A["Existing customer when policy activates"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-002 — Existing customer already below qualification

```mermaid
flowchart TD
    A["Existing customer already below qualification"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-003 — New customer registration

```mermaid
flowchart TD
    A["New customer registration"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-004 — Repeated deployment or activation

```mermaid
flowchart TD
    A["Repeated deployment or activation"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-005 — Earning without upgrade

```mermaid
flowchart TD
    A["Earning without upgrade"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-006 — Redemption while qualified

```mermaid
flowchart TD
    A["Redemption while qualified"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-007 — Redemption below qualification

```mermaid
flowchart TD
    A["Redemption below qualification"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-008 — All points spent

```mermaid
flowchart TD
    A["All points spent"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-009 — Automatic point expiry

```mermaid
flowchart TD
    A["Automatic point expiry"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-010 — Manual deduction

```mermaid
flowchart TD
    A["Manual deduction"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-011 — Manual addition without upgrade

```mermaid
flowchart TD
    A["Manual addition without upgrade"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-012 — Bill cancellation

```mermaid
flowchart TD
    A["Bill cancellation"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-013 — Refund and refund review

```mermaid
flowchart TD
    A["Refund and refund review"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-014 — Point transfer

```mermaid
flowchart TD
    A["Point transfer"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-015 — Failed or rolled-back transaction

```mermaid
flowchart TD
    A["Failed or rolled-back transaction"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-016 — Duplicate transaction replay

```mermaid
flowchart TD
    A["Duplicate transaction replay"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-017 — Normal tier upgrade

```mermaid
flowchart TD
    A["Normal tier upgrade"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-018 — Multiple upgrades

```mermaid
flowchart TD
    A["Multiple upgrades"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-019 — Sufficient points but insufficient services

```mermaid
flowchart TD
    A["Sufficient points but insufficient services"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-020 — New qualifying service

```mermaid
flowchart TD
    A["New qualifying service"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-021 — Repeated use of the same service

```mermaid
flowchart TD
    A["Repeated use of the same service"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-022 — Upgrade immediately before review

```mermaid
flowchart TD
    A["Upgrade immediately before review"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-023 — Fully qualified at review

```mermaid
flowchart TD
    A["Fully qualified at review"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-024 — Exactly equal qualification threshold

```mermaid
flowchart TD
    A["Exactly equal qualification threshold"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-025 — Below qualification threshold

```mermaid
flowchart TD
    A["Below qualification threshold"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-026 — One-tier downgrade

```mermaid
flowchart TD
    A["One-tier downgrade"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-027 — Multi-tier downgrade

```mermaid
flowchart TD
    A["Multi-tier downgrade"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-028 — Direct downgrade to lowest tier

```mermaid
flowchart TD
    A["Direct downgrade to lowest tier"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-029 — Already at lowest tier

```mermaid
flowchart TD
    A["Already at lowest tier"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-030 — Insufficient service qualification

```mermaid
flowchart TD
    A["Insufficient service qualification"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-031 — No activity but sufficient qualification

```mermaid
flowchart TD
    A["No activity but sufficient qualification"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-032 — Frequent activity but insufficient qualification

```mermaid
flowchart TD
    A["Frequent activity but insufficient qualification"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-033 — Warning 30 days before review

```mermaid
flowchart TD
    A["Warning 30 days before review"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-034 — Qualified at warning date

```mermaid
flowchart TD
    A["Qualified at warning date"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-035 — Qualification recovery after warning

```mermaid
flowchart TD
    A["Qualification recovery after warning"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-036 — Qualification loss inside warning window

```mermaid
flowchart TD
    A["Qualification loss inside warning window"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-037 — Upgrade after warning

```mermaid
flowchart TD
    A["Upgrade after warning"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-038 — Completed downgrade notification

```mermaid
flowchart TD
    A["Completed downgrade notification"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-039 — Notification failure

```mermaid
flowchart TD
    A["Notification failure"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-040 — Duplicate warning job

```mermaid
flowchart TD
    A["Duplicate warning job"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-041 — Review duration shortened

```mermaid
flowchart TD
    A["Review duration shortened"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-042 — Review duration extended

```mermaid
flowchart TD
    A["Review duration extended"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-043 — Scheduled mode changed to immediate

```mermaid
flowchart TD
    A["Scheduled mode changed to immediate"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-044 — Scheduled mode changed to disabled

```mermaid
flowchart TD
    A["Scheduled mode changed to disabled"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-045 — Scheduled mode changed to inactivity

```mermaid
flowchart TD
    A["Scheduled mode changed to inactivity"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-046 — Tier qualification thresholds changed

```mermaid
flowchart TD
    A["Tier qualification thresholds changed"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-047 — Archived downgrade target

```mermaid
flowchart TD
    A["Archived downgrade target"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-048 — Manual tier assignment

```mermaid
flowchart TD
    A["Manual tier assignment"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-049 — Central re-tier operation

```mermaid
flowchart TD
    A["Central re-tier operation"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-050 — Suspended customer

```mermaid
flowchart TD
    A["Suspended customer"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-051 — Deleted customer

```mermaid
flowchart TD
    A["Deleted customer"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-052 — Restored customer

```mermaid
flowchart TD
    A["Restored customer"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-053 — Family account activity

```mermaid
flowchart TD
    A["Family account activity"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-054 — Suspended or archived tenant

```mermaid
flowchart TD
    A["Suspended or archived tenant"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-055 — Tenant reactivation

```mermaid
flowchart TD
    A["Tenant reactivation"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-056 — Review before deadline

```mermaid
flowchart TD
    A["Review before deadline"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-057 — Review exactly at deadline

```mermaid
flowchart TD
    A["Review exactly at deadline"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-058 — Scheduler downtime

```mermaid
flowchart TD
    A["Scheduler downtime"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-059 — Duplicate review jobs

```mermaid
flowchart TD
    A["Duplicate review jobs"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-060 — Concurrent earning and review

```mermaid
flowchart TD
    A["Concurrent earning and review"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-061 — Concurrent expiry and review

```mermaid
flowchart TD
    A["Concurrent expiry and review"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-062 — Concurrent upgrade and review

```mermaid
flowchart TD
    A["Concurrent upgrade and review"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-063 — Policy version change during review

```mermaid
flowchart TD
    A["Policy version change during review"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-064 — Worker crash before commit

```mermaid
flowchart TD
    A["Worker crash before commit"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-065 — Worker crash after commit

```mermaid
flowchart TD
    A["Worker crash after commit"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-066 — Leap-year duration

```mermaid
flowchart TD
    A["Leap-year duration"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-067 — Tenant timezone

```mermaid
flowchart TD
    A["Tenant timezone"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-068 — Missing historical activity

```mermaid
flowchart TD
    A["Missing historical activity"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-069 — Cross-tenant isolation

```mermaid
flowchart TD
    A["Cross-tenant isolation"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```

## SQ-070 — Stale impact preview

```mermaid
flowchart TD
    A["Stale impact preview"] --> B{"Policy active and tenant eligible?"}
    B -- No --> C["No review mutation"]
    B -- Yes --> E{"Due / event path"}
    E -- "Before due / ordinary event" --> F["Preserve tier and cycle"]
    E -- "Due review" --> G["Lock customer and cycle; verify policy version"]
    G --> H{"Still eligible and below current tier threshold?"}
    H -- No --> I["Keep tier; scheduled cycle follows review rules"]
    H -- Yes --> J["Select highest qualifying lower active tier"]
    J --> K["Write decision and tier history atomically"]
    K --> L["Queue configured notification intent"]
    C --> M["Scenario test evidence recorded in inventory"]
    F --> M
    I --> M
    L --> M
```
