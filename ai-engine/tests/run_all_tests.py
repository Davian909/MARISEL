"""Master test runner for MARISEL AI Engine unit test suite."""

import os
import sys
import unittest

# Configure paths
CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, '..'))
sys.path.insert(0, AI_ENGINE_DIR)


def run_suite() -> int:
    """Discover and execute all test cases."""
    print("=" * 70)
    print("MARISEL AI ENGINE — UNIT TEST SUITE")
    print(f"Test Directory: {CURRENT_DIR}")
    print("=" * 70)

    loader = unittest.TestLoader()
    suite = loader.discover(start_dir=CURRENT_DIR, pattern='test_*.py')

    runner = unittest.TextTestRunner(verbosity=2)
    result = runner.run(suite)

    print("\n" + "=" * 70)
    print(f"Tests run: {result.testsRun}")
    print(f"Failures: {len(result.failures)}")
    print(f"Errors: {len(result.errors)}")
    print("=" * 70)

    return 0 if result.wasSuccessful() else 1


if __name__ == '__main__':
    exit_code = run_suite()
    sys.exit(exit_code)
