import time

target = int(input("Enter a target number: "))

s = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23]

subsets = [[]]

start_time = time.perf_counter()

for i in s:
    new_sets = []
    for subset in subsets:
        new_sets.append(subset+[i])
    subsets += new_sets

subsets.remove([])

found = False

for subset in subsets:
    if sum(subset) == target:
        print(subset, "Sum: ", sum(subset))
        found = True; break

if not found:
    print("No solution.")

end_time = time.perf_counter()
elapsed = end_time - start_time

print(f"Took {elapsed:.4f} seconds.")
